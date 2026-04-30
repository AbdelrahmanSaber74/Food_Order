<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\LogsActivity;

class Category extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = ['title', 'image_name', 'featured', 'active'];

    public function foods()
    {
        return $this->hasMany(Food::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', 'Yes');
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', 'Yes');
    }
}
