<?php

namespace App\Policies;

use App\Models\Message;
use App\Models\User;

class MessagePolicy
{
    public function view(User $user, Message $message): bool
    {
        return $user->is_owner === true;
    }

    public function update(User $user, Message $message): bool
    {
        return $user->is_owner === true;
    }
}
