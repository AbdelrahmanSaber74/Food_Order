<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'title'     => $this->title,
            'image_url' => $this->image_name
                ? asset('storage/images/' . $this->image_name)
                : null,
            'featured'  => $this->featured === 'Yes',
            'active'    => $this->active === 'Yes',
        ];
    }
}
