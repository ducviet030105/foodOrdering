<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use App\Services\OrderService;
use DomainException;
use Illuminate\Support\Str;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart, private OrderService $orders)
    {
    }

    public function show()
    {
        $totals = $this->cart->totals();
        if ($totals['items']->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống.');
        }

        session(['checkout_token' => Str::uuid()->toString()]);

        return view('checkout.show', $totals + ['user' => auth()->user()]);
    }

    public function store(CheckoutRequest $request)
    {
        $expected = session()->pull('checkout_token');
        if (!$expected || !hash_equals($expected, $request->input('checkout_token'))) {
            return redirect()->route('cart.index')
                ->with('error', 'Phiên đặt hàng đã hết hạn hoặc đã được gửi. Vui lòng kiểm tra "Đơn hàng của tôi".');
        }

        try {
            $order = $this->orders->place($request->user(), $request->validated());
        } catch (DomainException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);
            return redirect()->route('cart.index')->with('error', 'Đặt hàng thất bại, vui lòng thử lại sau.');
        }

        return redirect()->route('orders.show', $order)->with('success', "Đặt hàng thành công! Mã đơn: {$order->code}");
    }
}
