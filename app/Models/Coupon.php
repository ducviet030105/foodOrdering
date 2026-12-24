<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'discount_percent', 'min_order', 'expires_at', 'is_active'];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime', 'is_active' => 'boolean'];
    }

    public function isUsableFor(int $subtotal): bool
    {
        return $this->is_active
            && (!$this->expires_at || $this->expires_at->isFuture())
            && $subtotal >= $this->min_order;
    }

    public function discountFor(int $subtotal): int
    {
        return (int) floor($subtotal * $this->discount_percent / 100);
    }
}
