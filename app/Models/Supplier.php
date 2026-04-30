<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'contact_person', 'email', 'phone',
        'address', 'city', 'country', 'credit_limit',
        'payment_terms', 'status', 'notes',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'payment_terms' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($s) {
            if (empty($s->code)) {
                $s->code = 'SUP-' . strtoupper(\Illuminate\Support\Str::random(6));
            }
        });
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
}
