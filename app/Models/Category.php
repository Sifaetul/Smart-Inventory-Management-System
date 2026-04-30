<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'color', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($cat) {
            if (empty($cat->slug)) {
                $cat->slug = \Illuminate\Support\Str::slug($cat->name);
            }
        });
        static::updating(function ($cat) {
            if ($cat->isDirty('name') && empty($cat->slug)) {
                $cat->slug = \Illuminate\Support\Str::slug($cat->name);
            }
        });
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
