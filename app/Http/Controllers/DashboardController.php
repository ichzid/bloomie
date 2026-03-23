<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Order;
use Illuminate\Support\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $user = request()->user();

        if ($user?->role === UserRole::Admin || $user?->hasRole(UserRole::Admin->value)) {
            return Inertia::render('Admin/Dashboard', [
                'metrics' => [
                    'orders_today' => Order::query()
                        ->whereDate('created_at', Carbon::today())
                        ->count(),
                    'pending_confirmation' => Order::query()
                        ->where('status', OrderStatus::PendingPayment)
                        ->count(),
                    'revenue_this_month' => (float) Order::query()
                        ->whereIn('status', [
                            OrderStatus::Paid,
                            OrderStatus::Processing,
                            OrderStatus::Shipped,
                            OrderStatus::Delivered,
                        ])
                        ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                        ->sum('total'),
                ],
                'recentOrders' => Order::query()
                    ->latest()
                    ->limit(5)
                    ->get()
                    ->map(fn (Order $order) => [
                        'id' => $order->id,
                        'order_number' => $order->order_number,
                        'status' => $order->status?->value,
                        'recipient_name' => $order->recipient_name,
                        'total' => (float) $order->total,
                        'created_at' => $order->created_at?->toIso8601String(),
                    ])
                    ->values(),
            ]);
        }

        return Inertia::render('Dashboard');
    }
}
