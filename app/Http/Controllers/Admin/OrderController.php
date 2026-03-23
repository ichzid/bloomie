<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CancelOrderRequest;
use App\Http\Requests\Admin\OrderIndexRequest;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function index(OrderIndexRequest $request): Response
    {
        $filters = $request->validated();
        $status = $filters['status'] ?? 'all';
        $search = $filters['search'] ?? null;

        $orders = Order::query()
            ->with(['user:id,name,email'])
            ->when($status !== 'all' && $status, fn (Builder $query) => $query->where('status', $status))
            ->when($search, function (Builder $query, string $search): void {
                $query->where(function (Builder $builder) use ($search): void {
                    $builder
                        ->where('order_number', 'like', "%{$search}%")
                        ->orWhere('recipient_name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString()
            ->through(fn (Order $order) => $this->serializeOrderListItem($order));

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'filters' => [
                'status' => $status,
                'search' => $search,
            ],
            'statusTabs' => [
                ['value' => 'all', 'label' => 'Semua'],
                ['value' => OrderStatus::PendingPayment->value, 'label' => 'Menunggu Konfirmasi'],
                ['value' => OrderStatus::Paid->value, 'label' => 'Dibayar'],
                ['value' => OrderStatus::Processing->value, 'label' => 'Diproses'],
                ['value' => OrderStatus::Shipped->value, 'label' => 'Dikirim'],
                ['value' => OrderStatus::Delivered->value, 'label' => 'Selesai'],
                ['value' => OrderStatus::Cancelled->value, 'label' => 'Dibatalkan'],
            ],
        ]);
    }

    public function show(int $id): Response
    {
        $order = Order::query()
            ->with([
                'user:id,name,email',
                'confirmedBy:id,name',
                'items.product:id,name,slug',
            ])
            ->findOrFail($id);

        return Inertia::render('Admin/Orders/Show', [
            'order' => $this->serializeOrderDetail($order),
            'allowedActions' => $this->allowedActions($order),
            'customerWhatsappUrl' => $this->customerWhatsappUrl($order->recipient_phone),
        ]);
    }

    public function confirmPayment(int $id): RedirectResponse
    {
        $order = Order::query()->findOrFail($id);

        if ($order->status !== OrderStatus::PendingPayment) {
            return back()->with('error', 'Order ini tidak berada pada status menunggu pembayaran.');
        }

        $order->forceFill([
            'status' => OrderStatus::Paid,
            'payment_confirmed_at' => now(),
            'payment_confirmed_by' => request()->user()?->id,
        ])->save();

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function updateStatus(UpdateOrderStatusRequest $request, int $id): RedirectResponse
    {
        $order = Order::query()->findOrFail($id);
        $status = OrderStatus::from($request->string('status')->value());

        if (! $this->canTransition($order->status, $status)) {
            return back()->with('error', 'Perubahan status tidak valid atau melompati alur order.');
        }

        $payload = ['status' => $status];

        if ($status === OrderStatus::Shipped) {
            $payload['shipping_tracking'] = $request->string('shipping_tracking')->trim()->value() ?: null;
        }

        $order->forceFill($payload)->save();

        return back()->with('success', 'Status order berhasil diperbarui.');
    }

    public function cancel(CancelOrderRequest $request, int $id): RedirectResponse
    {
        $order = Order::query()
            ->with('items')
            ->findOrFail($id);

        if ($order->status === OrderStatus::Cancelled || $order->status === OrderStatus::Delivered) {
            return back()->with('error', 'Order ini tidak bisa dibatalkan.');
        }

        DB::transaction(function () use ($order, $request): void {
            $products = Product::query()
                ->with('variants:id,product_id,type,value,stock')
                ->whereIn('id', $order->items->pluck('product_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($order->items as $item) {
                $product = $products->get($item->product_id);

                if (! $product) {
                    continue;
                }

                $product->increment('stock', $item->quantity);
                $this->resolveVariant($product, 'size', $item->variant_size)?->increment('stock', $item->quantity);
                $this->resolveVariant($product, 'color', $item->variant_color)?->increment('stock', $item->quantity);
            }

            $order->forceFill([
                'status' => OrderStatus::Cancelled,
                'cancelled_at' => now(),
                'cancel_reason' => $request->string('cancel_reason')->trim()->value(),
            ])->save();
        });

        return back()->with('success', 'Order berhasil dibatalkan dan stok dikembalikan.');
    }

    private function serializeOrderListItem(Order $order): array
    {
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'status' => $order->status?->value,
            'recipient_name' => $order->recipient_name,
            'recipient_phone' => $order->recipient_phone,
            'customer_name' => $order->user?->name,
            'total' => (float) $order->total,
            'payment_method' => $order->payment_method?->value,
            'whatsapp_sent_at' => $order->whatsapp_sent_at?->toIso8601String(),
            'created_at' => $order->created_at?->toIso8601String(),
        ];
    }

    private function serializeOrderDetail(Order $order): array
    {
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'status' => $order->status?->value,
            'subtotal' => (float) $order->subtotal,
            'shipping_cost' => (float) $order->shipping_cost,
            'total' => (float) $order->total,
            'payment_method' => $order->payment_method?->value,
            'payment_confirmed_at' => $order->payment_confirmed_at?->toIso8601String(),
            'payment_confirmed_by' => $order->confirmedBy?->name,
            'shipping_tracking' => $order->shipping_tracking,
            'recipient_name' => $order->recipient_name,
            'recipient_phone' => $order->recipient_phone,
            'shipping_address' => $order->shipping_address,
            'notes' => $order->notes,
            'cancel_reason' => $order->cancel_reason,
            'cancelled_at' => $order->cancelled_at?->toIso8601String(),
            'whatsapp_sent_at' => $order->whatsapp_sent_at?->toIso8601String(),
            'created_at' => $order->created_at?->toIso8601String(),
            'customer' => [
                'name' => $order->user?->name,
                'email' => $order->user?->email,
            ],
            'items' => $order->items->map(fn ($item) => [
                'id' => $item->id,
                'product_name' => $item->product?->name ?? 'Produk',
                'product_slug' => $item->product?->slug,
                'variant_size' => $item->variant_size,
                'variant_color' => $item->variant_color,
                'quantity' => $item->quantity,
                'price' => (float) $item->price,
                'subtotal' => (float) $item->subtotal,
            ])->values(),
            'timeline' => $this->timeline($order),
        ];
    }

    private function timeline(Order $order): array
    {
        $current = $order->status;

        if ($current === OrderStatus::Cancelled) {
            return [
                [
                    'key' => OrderStatus::PendingPayment->value,
                    'label' => 'Order dibuat',
                    'state' => 'completed',
                ],
                [
                    'key' => OrderStatus::Cancelled->value,
                    'label' => 'Order dibatalkan',
                    'state' => 'current',
                ],
            ];
        }

        $flow = [
            OrderStatus::PendingPayment,
            OrderStatus::Paid,
            OrderStatus::Processing,
            OrderStatus::Shipped,
            OrderStatus::Delivered,
        ];

        $currentIndex = array_search($current, $flow, true);

        return collect($flow)->map(function (OrderStatus $status, int $index) use ($currentIndex) {
            return [
                'key' => $status->value,
                'label' => match ($status) {
                    OrderStatus::PendingPayment => 'Menunggu pembayaran',
                    OrderStatus::Paid => 'Pembayaran dikonfirmasi',
                    OrderStatus::Processing => 'Order diproses',
                    OrderStatus::Shipped => 'Order dikirim',
                    OrderStatus::Delivered => 'Order selesai',
                    default => $status->value,
                },
                'state' => $index < $currentIndex ? 'completed' : ($index === $currentIndex ? 'current' : 'upcoming'),
            ];
        })->values()->all();
    }

    private function allowedActions(Order $order): array
    {
        return [
            'can_confirm_payment' => $order->status === OrderStatus::PendingPayment,
            'can_cancel' => in_array($order->status, [
                OrderStatus::PendingPayment,
                OrderStatus::Paid,
                OrderStatus::Processing,
            ], true),
            'can_mark_processing' => $order->status === OrderStatus::Paid,
            'can_mark_shipped' => $order->status === OrderStatus::Processing,
            'can_mark_delivered' => $order->status === OrderStatus::Shipped,
        ];
    }

    private function canTransition(?OrderStatus $from, OrderStatus $to): bool
    {
        return match ($from) {
            OrderStatus::Paid => $to === OrderStatus::Processing,
            OrderStatus::Processing => $to === OrderStatus::Shipped,
            OrderStatus::Shipped => $to === OrderStatus::Delivered,
            default => false,
        };
    }

    private function customerWhatsappUrl(?string $phone): ?string
    {
        if (! $phone) {
            return null;
        }

        $number = preg_replace('/\D+/', '', $phone);

        return $number ? "https://wa.me/{$number}" : null;
    }

    private function resolveVariant(Product $product, string $type, ?string $value): ?ProductVariant
    {
        if (! $value) {
            return null;
        }

        return $product->variants
            ->first(fn (ProductVariant $variant) => $variant->type?->value === $type && $variant->value === $value);
    }
}
