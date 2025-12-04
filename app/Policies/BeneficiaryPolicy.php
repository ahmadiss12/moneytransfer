<?php

namespace App\Policies;

use App\Models\Beneficiary;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BeneficiaryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isUser();
    }

    public function view(User $user, Beneficiary $beneficiary): bool
    {
        return $user->id === $beneficiary->user_id;
    }

    public function create(User $user): bool
    {
        return $user->isUser();
    }

    public function update(User $user, Beneficiary $beneficiary): bool
    {
        return $user->id === $beneficiary->user_id;
    }

    public function delete(User $user, Beneficiary $beneficiary): bool
    {
        return $user->id === $beneficiary->user_id;
    }
}
