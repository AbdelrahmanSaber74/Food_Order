<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'status'           => $this->status,
            'food'             => $this->food,
            'price'            => $this->price,
            'qty'              => $this->qty,
            'delivery_fee'     => $this->delivery_fee,
            'coupon_discount'  => $this->coupon_discount,
            'total'            => $this->total,
            'order_date'       => $this->order_date?->toDateTimeString(),
            'customer_name'    => $this->customer_name,
            'customer_address' => $this->customer_address,
            'restaurant'       => $this->whenLoaded('restaurant', fn() => [
                'id'   => $this->restaurant->id,
                'name' => $this->restaurant->name,
            ]),
        ];
    }
}
