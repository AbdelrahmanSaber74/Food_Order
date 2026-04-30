<?php

namespace App\Services;

use App\Jobs\ProcessOrderPayment;
use App\Jobs\SendOrderNotification;
use App\Repositories\FoodRepository;
use App\Repositories\CategoryRepository;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class FoodOrderService
{
    public function __construct(
        protected FoodRepository     $foodRepo,
        protected CategoryRepository $categoryRepo,
        protected WalletService      $walletService,
    ) {}

    public function getHomepageData(): array
    {
        return [
            'categories' => $this->categoryRepo->getFeaturedCategories(),
            'foods'      => $this->foodRepo->getFeaturedFoods(),
        ];
    }

    public function placeOrder(array $data): Order
    {
        $order = Order::create([
            'food'             => $data['food'],
            'price'            => $data['price'],
            'qty'              => $data['qty'],
            'delivery_fee'     => $data['delivery_fee'] ?? 0,
            'coupon_discount'  => $data['discount'] ?? 0,
            'total'            => $data['total'],
            'order_date'       => now(),
            'status'           => 'Pending',
            'customer_name'    => $data['full_name'],
            'customer_contact' => $data['contact'],
            'customer_email'   => $data['email'],
            'customer_address' => $data['address'],
            'user_id'          => Auth::id(),
            'restaurant_id'    => $data['restaurant_id'] ?? null,
        ]);

        if (Auth::check()) {
            $this->walletService->creditCashback(Auth::user(), $order);
        }

        ProcessOrderPayment::dispatch($order);
        SendOrderNotification::dispatch($order);

        return $order;
    }

    public function calculateTotal(float $price, int $qty, float $deliveryFee, ?string $couponCode): array
    {
        $subtotal = $price * $qty;
        $discount = 0;

        if ($couponCode) {
            $coupon = \App\Models\Coupon::where('code', $couponCode)->valid()->first();
            if ($coupon) {
                $discount = $coupon->type === 'percentage'
                    ? ($subtotal * $coupon->value / 100)
                    : $coupon->value;
            }
        }

        return [
            'subtotal'     => $subtotal,
            'discount'     => $discount,
            'delivery_fee' => $deliveryFee,
            'total'        => max(0, $subtotal - $discount + $deliveryFee),
        ];
    }
}
