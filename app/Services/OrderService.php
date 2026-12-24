<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(private CartService $cart)
    {
    }
    public function place(User $user, array $data): Order
    {
        $cartItems = $this->cart->raw();
        if (!$cartItems) {
            throw new DomainException('Giỏ hàng đang trống.');
        }

        return DB::transaction(function () use ($user, $data, $cartItems) {
            $products = Product::whereIn('id', array_keys($cartItems))->lockForUpdate()->get()->keyBy('id');

            $subtotal = 0;
            $lines = [];
            foreach ($cartItems as $id => $qty) {
                $p = $products->get($id);
                if (!$p || !$p->is_active) {
                    throw new DomainException('Có món trong giỏ không còn được bán. Vui lòng kiểm tra lại giỏ hàng.');
                }
                if ($p->stock < $qty) {
                    throw new DomainException("\"{$p->name}\" chỉ còn {$p->stock} phần.");
                }
                $subtotal += $p->price * $qty;
                $lines[] = [$p, (int) $qty];
            }

            $coupon = $this->cart->coupon();
            $discount = ($coupon && $coupon->isUsableFor($subtotal)) ? $coupon->discountFor($subtotal) : 0;
            $shipping = $this->cart->shipping($subtotal);

            $order = Order::create([
                'code' => 'CF' . now()->format('ymd') . strtoupper(Str::random(5)),
                'user_id' => $user->id,
                'receiver_name' => $data['receiver_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'note' => $data['note'] ?? null,
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'discount' => $discount,
                'total' => max(0, $subtotal - $discount + $shipping),
                'coupon_code' => $discount > 0 ? $coupon->code : null,
                'payment_method' => 'cod',
                'status' => Order::PENDING,
            ]);

            foreach ($lines as [$p, $qty]) {
                $order->items()->create([
                    'product_id' => $p->id,
                    'product_name' => $p->name,
                    'price' => $p->price,
                    'quantity' => $qty,
                ]);
                $p->decrement('stock', $qty);
            }

            $this->cart->clear();

            return $order;
        });
    }

    public function transition(Order $order, string $to): Order
    {
        return DB::transaction(function () use ($order, $to) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (!Order::canTransition($order->status, $to)) {
                throw new DomainException(
                    'Không thể chuyển từ "' . (Order::STATUSES[$order->status] ?? $order->status) . '" sang "' . (Order::STATUSES[$to] ?? $to) . '".'
                );
            }

            if ($to === Order::CANCELLED) {
                foreach ($order->items()->whereNotNull('product_id')->get() as $item) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => $to]);

            return $order;
        });
    }
}
