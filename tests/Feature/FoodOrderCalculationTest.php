<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\FoodOrderService;
use App\Models\Coupon;
use Illuminate\Foundation\Testing\RefreshDatabase;

class FoodOrderCalculationTest extends TestCase
{
    use RefreshDatabase;

    private FoodOrderService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(FoodOrderService::class);
    }

    public function test_calculation_with_percentage_coupon()
    {
        $coupon = Coupon::factory()->create([
            'code'        => 'SAVE10',
            'type'        => 'percentage',
            'value'       => 10,
            'active'      => 'Yes',
            'expiry_date' => now()->addDays(30),
            'limit'       => 100,
            'used'        => 0,
        ]);

        $result = $this->service->calculateTotal(100, 1, 20, 'SAVE10');

        $this->assertEquals(100, $result['subtotal']);
        $this->assertEquals(20, $result['delivery_fee']);
        $this->assertEquals(10, $result['discount']);
        $this->assertEquals(110, $result['total']); // 100 + 20 - 10
    }

    public function test_calculation_with_fixed_coupon()
    {
        Coupon::factory()->create([
            'code'        => 'FLAT15',
            'type'        => 'fixed',
            'value'       => 15,
            'active'      => 'Yes',
            'expiry_date' => now()->addDays(30),
            'limit'       => 100,
            'used'        => 0,
        ]);

        $result = $this->service->calculateTotal(100, 1, 20, 'FLAT15');

        $this->assertEquals(105, $result['total']); // 100 + 20 - 15
    }

    public function test_calculation_without_coupon()
    {
        $result = $this->service->calculateTotal(50, 2, 10, null);

        $this->assertEquals(100, $result['subtotal']);
        $this->assertEquals(0, $result['discount']);
        $this->assertEquals(110, $result['total']); // 100 + 10
    }

    public function test_calculation_with_invalid_coupon_applies_no_discount()
    {
        $result = $this->service->calculateTotal(100, 1, 20, 'NONEXISTENT');

        $this->assertEquals(0, $result['discount']);
        $this->assertEquals(120, $result['total']);
    }
}
