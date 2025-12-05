<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TransactionController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $user = Auth::user();

        // Simple query: transfers where user is sender OR receiver
        // Use distinct() to ensure only one row per transfer
        $transactions = $this->baseQuery($user->id, $request)
            ->select('transfers.*')
            ->distinct()
            ->with(['sender', 'receiver'])
            ->orderByDesc('transfers.created_at')
            ->get();

        // For wallet-to-wallet transfers, filter to get only the record with correct balance_after
        // Two records are created (one for sender with sender's balance_after, one for receiver with receiver's balance_after)
        // Both have the same sender_id and receiver_id, so we group them and select the correct one
        $grouped = $transactions->groupBy(function ($transaction) {
            if ($transaction->type === 'wallet_to_wallet') {
                // Group by transaction details (both records share these)
                // Use a combination that uniquely identifies the transaction pair
                return sprintf(
                    'w2w_%s_%s_%s_%d',
                    $transaction->sender_id,
                    $transaction->receiver_id,
                    $transaction->amount ?? $transaction->send_amount,
                    $transaction->created_at->timestamp
                );
            }
            return 'other_' . $transaction->id;
        });

        $filteredTransactions = $grouped->map(function ($group) use ($user) {
            if ($group->count() === 2 && $group->first()->type === 'wallet_to_wallet') {
                // Two records exist - select based on user's role
                // Sender record is created first (lower ID), receiver second (higher ID)
                $sorted = $group->sortBy('id');
                $isSender = $group->first()->sender_id === $user->id;
                // Return first record (sender's) if user is sender, second (receiver's) if user is receiver
                return $isSender ? $sorted->first() : $sorted->last();
            }
            // For single records or non-wallet-to-wallet, return the first (and only) record
            return $group->first();
        })->values();

        return view('user.transactions.index', [
            'transactions' => $filteredTransactions,
            'range' => $request->get('range'),
            'from' => $request->get('from'),
            'to' => $request->get('to'),
        ]);
    }

    public function show(Request $request, $encryptedId)
    {
        // Decrypt the ID from URL
        try {
            $id = decryptId($encryptedId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Log URL tampering attempt
            Log::channel('custom')->warning('URL Tampering Detected - Invalid encrypted transaction ID', [
                'user_id' => Auth::id(),
                'encrypted_value' => $encryptedId,
                'ip' => $request->ip(),
                'route' => $request->path(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        } catch (\Exception $e) {
            Log::channel('custom')->warning('Suspicious encrypted ID access attempt', [
                'encrypted_value' => $encryptedId,
                'ip' => $request->ip(),
                'route' => $request->path(),
                'error' => $e->getMessage(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        }

        $transaction = Transfer::with(['sender', 'receiver'])->findOrFail($id);
        
        // Authorization check: Ensure user can only view their own transactions
        try {
            $this->authorize('view', $transaction);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            // Log unauthorized access attempt
            Log::channel('custom')->warning('Unauthorized transaction access attempt', [
                'user_id' => Auth::id(),
                'transfer_id' => $id,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Unauthorized. You can only view your own transactions.');
        }

        return view('user.transactions.show', [
            'transaction' => $transaction,
        ]);
    }

    public function exportExcel(Request $request)
    {
        $user = Auth::user();

        $transactions = $this->baseQuery($user->id, $request)
            ->select('transfers.*')
            ->distinct()
            ->with(['sender', 'receiver'])
            ->orderByDesc('created_at')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $headers = [
            'Date',
            'Type',
            'Amount',
            'Currency',
            'Phone',
            'Status',
            'Balance After',
            'Fees',
            'LTN Code',
        ];

        $col = 1;
        foreach ($headers as $header) {
            $sheet->setCellValueByColumnAndRow($col++, 1, $header);
        }

        $row = 2;
        foreach ($transactions as $tx) {
            $isSender = $tx->sender_id === $user->id;
            $currency = $tx->currency ?? $tx->source_currency;
            $amount = $tx->amount ?? $tx->send_amount;
            $phone = $isSender
                ? optional($tx->receiver)->phone
                : optional($tx->sender)->phone;
            $balanceAfter = $currency === 'LBP' ? $tx->balance_lbp_after : $tx->balance_after;

            $col = 1;
            $sheet->setCellValueByColumnAndRow($col++, $row, $tx->created_at?->format('Y-m-d H:i:s'));
            $sheet->setCellValueByColumnAndRow($col++, $row, $this->typeLabel($tx->type));
            $sheet->setCellValueByColumnAndRow($col++, $row, $amount);
            $sheet->setCellValueByColumnAndRow($col++, $row, $currency);
            $sheet->setCellValueByColumnAndRow($col++, $row, $phone);
            $sheet->setCellValueByColumnAndRow($col++, $row, $tx->status);
            $sheet->setCellValueByColumnAndRow($col++, $row, $balanceAfter);
            $sheet->setCellValueByColumnAndRow($col++, $row, $tx->fee_amount);
            $sheet->setCellValueByColumnAndRow($col++, $row, $tx->ltn_code);

            $row++;
        }

        $fileName = 'transactions_' . now()->format('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function baseQuery(int $userId, Request $request)
    {
        // Query transfers where user is sender OR receiver
        // No need for distinct here as we'll use groupBy in the main query
        $query = Transfer::where(function ($q) use ($userId) {
            $q->where('sender_id', $userId)->orWhere('receiver_id', $userId);
        });

        $range = $request->get('range');
        $from = $request->get('from');
        $to = $request->get('to');

        if ($from || $to) {
            $fromDate = $from ? Carbon::parse($from)->startOfDay() : Carbon::minValue();
            $toDate = $to ? Carbon::parse($to)->endOfDay() : Carbon::now();
            $query->whereBetween('created_at', [$fromDate, $toDate]);
        } elseif ($range) {
            $now = Carbon::now();
            switch ($range) {
                case '1day':
                    $query->where('created_at', '>=', $now->copy()->subDay());
                    break;
                case '1week':
                    $query->where('created_at', '>=', $now->copy()->subWeek());
                    break;
                case '1month':
                    $query->where('created_at', '>=', $now->copy()->subMonth());
                    break;
            }
        }

        return $query;
    }

    private function typeLabel(?string $type): string
    {
        return match ($type) {
            'wallet_to_wallet' => 'Wallet to Wallet',
            'cash_out' => 'Cash Out',
            default => 'Transfer',
        };
    }
}
