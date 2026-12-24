<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use DomainException;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->withCount('items')->latest()->paginate(8);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return view('orders.show', ['order' => $order->load('items.product.category')]);
    }

    public function cancel(Request $request, Order $order, OrderService $service)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if (!$order->canBeCancelledByCustomer()) {
            return back()->with('error', 'Đơn hàng đã được xác nhận, không thể tự hủy. Vui lòng liên hệ cửa hàng.');
        }

        try {
            $service->transition($order, Order::CANCELLED);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Đã hủy đơn hàng.');
    }
}
