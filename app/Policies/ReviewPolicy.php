<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'customer';
    }

    public function delete(User $user, Review $review): bool
    {
        return $user->role === 'admin' || $review->user_id === $user->id;
    }
}
