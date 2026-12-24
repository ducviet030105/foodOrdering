<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use DomainException;
use Illuminate\Support\Collection;

class CartService
{
    public const FREE_SHIPPING_FROM = 200000;
    public const SHIPPING_FEE = 15000;

    public function raw(): array
    {
        return session('cart', []);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function add(Product $product, int $qty): void
    {
        $this->assertSellable($product);
        $cart = $this->raw();
        $new = ($cart[$product->id] ?? 0) + $qty;
        if ($new > $product->stock) {
            throw new DomainException("Chỉ còn {$product->stock} phần \"{$product->name}\".");
        }
        $cart[$product->id] = $new;
        session(['cart' => $cart]);
    }

    public function update(Product $product, int $qty): void
    {
        $cart = $this->raw();
        if (!isset($cart[$product->id])) {
            return;
        }
        if ($qty <= 0) {
            unset($cart[$product->id]);
        } else {
            $this->assertSellable($product);
            if ($qty > $product->stock) {
                throw new DomainException("Chỉ còn {$product->stock} phần \"{$product->name}\".");
            }
            $cart[$product->id] = $qty;
        }
        session(['cart' => $cart]);
    }

    public function remove(Product $product): void
    {
        $cart = $this->raw();
        unset($cart[$product->id]);
        session(['cart' => $cart]);
    }

    public function clear(): void
    {
        session()->forget(['cart', 'coupon']);
    }

    /** @return Collection<int, array{product: Product, quantity: int, subtotal: int}> */
    public function items(): Collection
    {
        $cart = $this->raw();
        if (!$cart) {
            return collect();
        }
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        return collect($cart)->map(function ($qty, $id) use ($products) {
            $p = $products->get($id);
            return $p ? ['product' => $p, 'quantity' => (int) $qty, 'subtotal' => $p->price * (int) $qty] : null;
        })->filter()->values();
    }

    public function subtotal(): int
    {
        return (int) $this->items()->sum('subtotal');
    }

    public function shipping(int $subtotal): int
    {
        if ($subtotal === 0 || $subtotal >= self::FREE_SHIPPING_FROM) {
            return 0;
        }
        return self::SHIPPING_FEE;
    }

    public function coupon(): ?Coupon
    {
        $code = session('coupon');
        return $code ? Coupon::where('code', $code)->first() : null;
    }

    public function applyCoupon(string $code): void
    {
        $coupon = Coupon::where('code', strtoupper(trim($code)))->first();
        if (!$coupon || !$coupon->is_active || ($coupon->expires_at && $coupon->expires_at->isPast())) {
            throw new DomainException('Mã giảm giá không hợp lệ hoặc đã hết hạn.');
        }
        if ($this->subtotal() < $coupon->min_order) {
            throw new DomainException('Đơn tối thiểu để dùng mã này là ' . \App\Support\Money::vnd($coupon->min_order) . '.');
        }
        session(['coupon' => $coupon->code]);
    }

    public function removeCoupon(): void
    {
        session()->forget('coupon');
    }

    /** @return array{items: Collection, subtotal: int, shipping: int, discount: int, total: int, coupon: ?Coupon} */
    public function totals(): array
    {
        $items = $this->items();
        $subtotal = (int) $items->sum('subtotal');
        $coupon = $this->coupon();
        $discount = ($coupon && $coupon->isUsableFor($subtotal)) ? $coupon->discountFor($subtotal) : 0;
        if ($coupon && !$coupon->isUsableFor($subtotal)) {
            $coupon = null;
        }
        $shipping = $this->shipping($subtotal);

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'discount' => $discount,
            'total' => max(0, $subtotal - $discount + $shipping),
            'coupon' => $coupon,
        ];
    }

    private function assertSellable(Product $product): void
    {
        if (!$product->is_active || $product->stock < 1) {
            throw new DomainException("\"{$product->name}\" hiện đã hết hàng.");
        }
    }
}
