<?php

namespace Tests\Feature;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RestaurantOwnerTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_access_own_dashboard()
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $this->actingAs($owner)->get('/owner')->assertOk();
    }

    public function test_non_owner_cannot_access_owner_dashboard()
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer)->get('/owner')->assertForbidden();
    }

    public function test_admin_cannot_access_owner_dashboard_via_owner_role()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/owner')->assertForbidden();
    }
}
