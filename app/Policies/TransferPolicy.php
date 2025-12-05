<?php

namespace App\Policies;

use App\Models\Transfer;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TransferPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view the transfer.
     */
    public function view(User $user, Transfer $transfer): bool
    {
        // User can view if they are the sender or receiver
        return $transfer->sender_id === $user->id || $transfer->receiver_id === $user->id;
    }

    /**
     * Determine if the user can update the transfer.
     */
    public function update(User $user, Transfer $transfer): bool
    {
        // Only sender can update (cancel) their own transfers
        return $transfer->sender_id === $user->id && $transfer->status === 'pending';
    }

    /**
     * Determine if the user can delete the transfer.
     */
    public function delete(User $user, Transfer $transfer): bool
    {
        // Only sender can delete their own pending transfers
        return $transfer->sender_id === $user->id && $transfer->status === 'pending';
    }
}

