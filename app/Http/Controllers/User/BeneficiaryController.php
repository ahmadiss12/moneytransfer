<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\BeneficiaryRequest;
use App\Models\Beneficiary;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BeneficiaryController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $this->authorize('viewAny', Beneficiary::class);

        $search = $request->query('search');
        $category = $request->query('category');

        $beneficiaries = Beneficiary::ownedBy($request->user()->id)
            ->when($search, function ($query, $search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('first_name', 'like', "%$search%")
                        ->orWhere('last_name', 'like', "%$search%")
                        ->orWhere('nickname', 'like', "%$search%")
                        ->orWhere('phone', 'like', "%$search%");
                });
            })
            ->when($category && $category !== 'all', function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->orderBy('first_name')
            ->get();

        if ($request->ajax()) {
            $html = view('beneficiaries.partials.card-grid', [
                'beneficiaries' => $beneficiaries,
            ])->render();

            return response()->json([
                'html' => $html,
                'count' => $beneficiaries->count(),
            ]);
        }

        return view('beneficiaries.index', [
            'beneficiaries' => $beneficiaries,
            'categories' => Beneficiary::CATEGORIES,
            'activeCategory' => $category,
            'searchTerm' => $search,
        ]);
    }

    public function create()
    {
        $this->authorize('create', Beneficiary::class);

        return view('beneficiaries.create', [
            'categories' => Beneficiary::CATEGORIES,
        ]);
    }

    public function store(BeneficiaryRequest $request)
    {
        $this->authorize('create', Beneficiary::class);

        $normalizedPhone = $this->normalizePhone($request->input('phone'));
        $userId = $request->user()->id;

        // Check if phone exists in users table
        $userExists = \App\Models\User::where('phone', $normalizedPhone)->exists();
        if (!$userExists) {
            return back()
                ->withErrors(['phone' => 'No account exists with this phone number.'])
                ->withInput();
        }

        $exists = Beneficiary::ownedBy($userId)
            ->where('phone', $normalizedPhone)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['phone' => 'Beneficiary already exists.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $userId, $normalizedPhone) {
            Beneficiary::create([
                'user_id' => $userId,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone' => $normalizedPhone,
                'nickname' => $request->nickname,
                'relationship' => $request->relationship,
                'category' => $request->category,
                'notes' => $request->notes,
            ]);
        });

        return redirect()
            ->route('beneficiaries.index')
            ->with('success', 'Beneficiary added successfully.');
    }

    public function edit(Beneficiary $beneficiary)
    {
        $this->authorize('update', $beneficiary);

        return view('beneficiaries.edit', [
            'beneficiary' => $beneficiary,
            'categories' => Beneficiary::CATEGORIES,
        ]);
    }

    public function update(BeneficiaryRequest $request, Beneficiary $beneficiary)
    {
        $this->authorize('update', $beneficiary);

        $normalizedPhone = $this->normalizePhone($request->input('phone'));

        $exists = Beneficiary::ownedBy($request->user()->id)
            ->where('phone', $normalizedPhone)
            ->where('id', '!=', $beneficiary->id)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['phone' => 'Beneficiary already exists.'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $beneficiary, $normalizedPhone) {
            $beneficiary->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone' => $normalizedPhone,
                'nickname' => $request->nickname,
                'relationship' => $request->relationship,
                'category' => $request->category,
                'notes' => $request->notes,
            ]);
        });

        return redirect()
            ->route('beneficiaries.index')
            ->with('success', 'Beneficiary updated successfully.');
    }

    public function destroy(Beneficiary $beneficiary)
    {
        $this->authorize('delete', $beneficiary);

        $beneficiary->delete();

        return redirect()
            ->route('beneficiaries.index')
            ->with('success', 'Beneficiary deleted successfully.');
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($digits, '961')) {
            $digits = substr($digits, 3);
        }

        if (!str_starts_with($digits, '0')) {
            $digits = '0' . $digits;
        }

        return $digits;
    }
}
