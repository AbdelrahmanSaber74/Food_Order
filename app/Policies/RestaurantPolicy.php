<?php

namespace App\Policies;

use App\Models\Restaurant;
use App\Models\User;

class RestaurantPolicy
{
    public function manage(User $user, Restaurant $restaurant): bool
    {
        return $user->role === 'admin'
            || $restaurant->user_id === $user->id;
    }
}
