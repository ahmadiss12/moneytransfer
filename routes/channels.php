<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Chat channel authorization
// Format: chat.{user1_id}.{user2_id} (always sorted so user1_id < user2_id)
Broadcast::channel('chat.{userId1}.{userId2}', function ($user, $userId1, $userId2) {
    // User can only listen to channels where they are one of the participants
    return (int) $user->id === (int) $userId1 || (int) $user->id === (int) $userId2;
});

// Notification channel authorization
// Format: user.{userId}.notifications
Broadcast::channel('user.{userId}.notifications', function ($user, $userId) {
    // User can only listen to their own notification channel
    return (int) $user->id === (int) $userId;
});

// User private channel authorization
// Format: user.{id}
Broadcast::channel('user.{id}', function ($user, $id) {
    // User can only listen to their own private channel
    return (int) $user->id === (int) $id;
});

