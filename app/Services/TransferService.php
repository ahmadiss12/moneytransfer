<?php

namespace App\Services;

use App\Models\Transfer;
use App\Models\Beneficiary;
use App\Models\ExchangeRate;
use Illuminate\Support\Facades\DB;

class TransferService
{
    protected $paymentService;
    protected $exchangeRateService;

    public function __construct(PaymentService $paymentService, ExchangeRateService $exchangeRateService)
    {
        $this->paymentService = $paymentService;
        $this->exchangeRateService = $exchangeRateService;
    }

    public function createTransfer(array $data): Transfer
    {
        return DB::transaction(function () use ($data) {
            // Get exchange rate
            $rate = $this->exchangeRateService->getRate(
                $data['source_currency'],
                $data['destination_currency']
            );

            // Calculate amounts
            $sendAmount = $data['send_amount'];
            $feePercentage = $rate->fee_percentage;
            $feeAmount = ($sendAmount * $feePercentage) / 100;
            $receiveAmount = ($sendAmount - $feeAmount) * $rate->rate;

            // Create transfer
            $transfer = Transfer::create([
                'sender_id' => auth()->id(),
                'beneficiary_id' => $data['beneficiary_id'],
                'source_currency' => $data['source_currency'],
                'destination_currency' => $data['destination_currency'],
                'send_amount' => $sendAmount,
                'receive_amount' => $receiveAmount,
                'exchange_rate' => $rate->rate,
                'fee_amount' => $feeAmount,
                'fee_percentage' => $feePercentage,
                'payment_method' => $data['payment_method'],
                'payout_method' => $data['payout_method'],
                'status' => 'pending',
            ]);

            return $transfer;
        });
    }

    public function processPayment(Transfer $transfer, array $paymentData): bool
    {
        try {
            $paymentIntent = $this->paymentService->createPaymentIntent(
                $transfer->send_amount,
                $transfer->source_currency
            );

            // Store payment intent ID
            $transfer->update([
                'reference_number' => $paymentIntent['id'],
            ]);

            // Confirm payment
            if ($this->paymentService->confirmPayment($paymentIntent['id'])) {
                $transfer->markAsInitiated();
                return true;
            }

            return false;
        } catch (\Exception $e) {
            $transfer->markAsFailed();
            return false;
        }
    }
}

