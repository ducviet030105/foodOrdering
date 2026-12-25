<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $completed = Order::completed();

        // Doanh thu: chỉ tính đơn Completed.
        $recent = Order::completed()->where('created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->get(['total', 'created_at']);

        $daily = collect(range(13, 0))->map(function ($d) use ($recent) {
            $day = now()->subDays($d)->startOfDay();
            return [
                'label' => $day->format('d/m'),
                'value' => (int) $recent->filter(fn ($o) => $o->created_at->isSameDay($day))->sum('total'),
            ];
        });

        $monthly = collect(range(5, 0))->map(function ($m) use ($recent) {
            $month = now()->subMonths($m)->startOfMonth();
            return [
                'label' => $month->format('m/Y'),
                'value' => (int) $recent->filter(fn ($o) => $o->created_at->isSameMonth($month))->sum('total'),
            ];
        });

        $topProducts = OrderItem::select('product_name', DB::raw('SUM(quantity) as sold'))
            ->whereHas('order', fn ($q) => $q->completed())
            ->groupBy('product_name')->orderByDesc('sold')->take(5)->get();

        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'products' => Product::count(),
                'orders' => Order::count(),
                'pending' => Order::where('status', Order::PENDING)->count(),
                'completed' => $completed->count(),
                'revenue' => (int) Order::completed()->sum('total'),
            ],
            'daily' => $daily,
            'monthly' => $monthly,
            'topProducts' => $topProducts,
            'latestOrders' => Order::with('user')->latest()->take(6)->get(),
        ]);
    }
}
