<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Topic;
use App\Models\User;

final class TopicPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can("topics.view") || $user->can("topics.view-any");
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Topic $topic): bool
    {
        return $user->can("topics.view-any") ||
            ($topic->user_id === $user->id && $user->can("topics.view"));
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can("topics.create");
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Topic $topic): bool
    {
        return $user->can("topics.update-any") ||
            ($topic->user_id === $user->id && $user->can("topics.update"));
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Topic $topic): bool
    {
        return $user->can("topics.delete-any") ||
            ($topic->user_id === $user->id && $user->can("topics.delete"));
    }
}
