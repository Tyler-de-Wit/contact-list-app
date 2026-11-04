<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Message;
use App\Models\User;

final class MessagePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('messages.view') || $user->can('messages.view-any');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Message $message): bool
    {
        return $user->can('messages.view-any') ||
            ($message->user_id === $user->id && $user->can('messages.view'));
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('messages.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Message $message): bool
    {
        return $user->can('messages.update-any') ||
            ($message->user_id === $user->id && $user->can('messages.update'));
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Message $message): bool
    {
        return $user->can('messages.delete-any') ||
            ($message->user_id === $user->id && $user->can('messages.delete'));
    }
}
