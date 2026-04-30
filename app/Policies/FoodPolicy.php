<?php

namespace App\Policies;

use App\Models\Food;
use App\Models\User;

class FoodPolicy
{
    public function manage(User $user, Food $food): bool
    {
        return $user->role === 'admin'
            || ($user->role === 'owner' && $food->restaurant?->user_id === $user->id);
    }
}
