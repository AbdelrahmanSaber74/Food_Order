<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FoodResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'price'       => $this->price,
            'image_url'   => $this->image_name
                ? asset('storage/images/' . $this->image_name)
                : null,
            'featured'    => $this->featured === 'Yes',
            'active'      => $this->active === 'Yes',
            'category'    => $this->whenLoaded('category', fn() => [
                'id'    => $this->category->id,
                'title' => $this->category->title,
            ]),
            'restaurant'  => $this->whenLoaded('restaurant', fn() => [
                'id'   => $this->restaurant->id,
                'name' => $this->restaurant->name,
            ]),
        ];
    }
}
