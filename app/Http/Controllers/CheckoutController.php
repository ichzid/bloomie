<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Models\PaymentAccount;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\SiteSetting;
use App\Support\OrderWhatsappUrlGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    private const CART_SESSION_KEY = 'cart.items';

    public function __construct(
        private readonly OrderWhatsappUrlGenerator $whatsappUrlGenerator,
    ) {
    }

    public function index(Request $request): Response|RedirectResponse
    {
        $cartItems = $this->cartItems($request);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Cart masih kosong. Tambahkan produk dulu sebelum checkout.');
        }

        return Inertia::render('Checkout/Index', [
            'cart' => [
                'items' => $cartItems->values(),
                'summary' => $this->cartSummary($cartItems),
            ],
            'paymentAccounts' => $this->paymentAccounts(),
            'paymentMethods' => $this->paymentMethods(),
            'checkoutDefaults' => [
                'recipient_name' => $request->user()?->name ?? '',
                'recipient_phone' => '',
                'shipping_address' => '',
                'payment_method' => '',
                'notes' => '',
            ],
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $cartItems = $this->cartItems($request);

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Cart masih kosong. Tambahkan produk dulu sebelum checkout.');
        }

        $payload = $request->validated();

        $order = DB::transaction(function () use ($request, $cartItems, $payload): Order {
            $products = Product::query()
                ->with('variants:id,product_id,type,value,stock')
                ->whereIn('id', $cartItems->pluck('product_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = (float) $cartItems->sum('subtotal');

            $order = Order::create([
                'user_id' => $request->user()?->id,
                'order_number' => $this->generateOrderNumber(),
                'status' => OrderStatus::PendingPayment,
                'subtotal' => $subtotal,
                'shipping_cost' => 0,
                'total' => $subtotal,
                'payment_method' => $payload['payment_method'],
                'recipient_name' => $payload['recipient_name'],
                'recipient_phone' => $payload['recipient_phone'],
                'shipping_address' => $payload['shipping_address'],
                'notes' => $payload['notes'] ?? null,
            ]);

            foreach ($cartItems as $item) {
                $product = $products->get($item['product_id']);

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'Salah satu produk di cart sudah tidak tersedia.',
                    ]);
                }

                if ($product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$product->name} tidak mencukupi.",
                    ]);
                }

                $sizeVariant = $this->resolveVariant($product, 'size', $item['variant_size']);
                $colorVariant = $this->resolveVariant($product, 'color', $item['variant_color']);

                if ($sizeVariant && $sizeVariant->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok ukuran {$sizeVariant->value} untuk {$product->name} tidak mencukupi.",
                    ]);
                }

                if ($colorVariant && $colorVariant->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok warna {$colorVariant->value} untuk {$product->name} tidak mencukupi.",
                    ]);
                }

                $order->items()->create([
                    'product_id' => $product->id,
                    'variant_size' => $item['variant_size'],
                    'variant_color' => $item['variant_color'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $product->decrement('stock', $item['quantity']);
                $sizeVariant?->decrement('stock', $item['quantity']);
                $colorVariant?->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        $request->session()->forget(self::CART_SESSION_KEY);
        $request->session()->put('checkout.last_order_number', $order->order_number);

        return redirect()->route('checkout.success', $order->order_number)
            ->with('success', 'Order berhasil dibuat. Lanjutkan konfirmasi pembayaran via WhatsApp.');
    }

    public function success(Request $request, string $orderNumber): Response
    {
        $order = $this->findOrder($orderNumber);
        $this->authorizeOrderAccess($request, $order);

        return Inertia::render('Checkout/Success', [
            'order' => $this->serializeOrder($order),
            'wa_url' => $this->whatsappUrlGenerator->generate($order),
            'payment_accounts' => $this->paymentAccounts(),
            'shop' => [
                'name' => SiteSetting::value('shop.name', 'Bloome'),
                'tagline' => SiteSetting::value('shop.tagline', 'Flower Atelier'),
                'whatsapp_number' => SiteSetting::value('shop.whatsapp_number', '6281234567890'),
            ],
        ]);
    }

    public function markWhatsappSent(Request $request, string $orderNumber): JsonResponse|RedirectResponse
    {
        $order = $this->findOrder($orderNumber);
        $this->authorizeOrderAccess($request, $order);

        if (! $order->whatsapp_sent_at) {
            $order->forceFill([
                'whatsapp_sent_at' => now(),
            ])->save();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'marked' => true,
                'whatsapp_sent_at' => $order->whatsapp_sent_at?->toIso8601String(),
            ]);
        }

        return back()->with('success', 'Waktu konfirmasi WhatsApp berhasil dicatat.');
    }

    public function cancel(Request $request, string $orderNumber): RedirectResponse
    {
        $order = $this->findOrder($orderNumber);
        $this->authorizeOrderAccess($request, $order);

        if (! $order->canBeCancelled()) {
            return back()->with('error', 'Order ini sudah tidak bisa dibatalkan.');
        }

        DB::transaction(function () use ($order): void {
            $order->loadMissing('items.product.variants');

            foreach ($order->items as $item) {
                $item->product?->increment('stock', $item->quantity);
                $this->resolveVariant($item->product, 'size', $item->variant_size)?->increment('stock', $item->quantity);
                $this->resolveVariant($item->product, 'color', $item->variant_color)?->increment('stock', $item->quantity);
            }

            $order->forceFill([
                'status' => OrderStatus::Cancelled,
                'cancelled_at' => now(),
                'cancel_reason' => 'Dibatalkan oleh customer',
            ])->save();
        });

        return redirect()->route('checkout.success', $order->order_number)
            ->with('success', 'Order berhasil dibatalkan.');
    }

    private function cartItems(Request $request)
    {
        return collect($request->session()->get(self::CART_SESSION_KEY, []))
            ->values()
            ->map(function (array $item): array {
                $item['subtotal'] = round($item['price'] * $item['quantity'], 2);

                return $item;
            });
    }

    private function cartSummary($items): array
    {
        return [
            'unique_items' => $items->count(),
            'total_items' => $items->sum('quantity'),
            'subtotal' => round($items->sum('subtotal'), 2),
        ];
    }

    private function paymentAccounts()
    {
        return PaymentAccount::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (PaymentAccount $account) => [
                'id' => $account->id,
                'bank_name' => $account->bank_name,
                'account_number' => $account->account_number,
                'account_name' => $account->account_name,
            ])
            ->values();
    }

    private function paymentMethods(): array
    {
        return [
            ['value' => 'bca', 'label' => 'BCA'],
            ['value' => 'mandiri', 'label' => 'Mandiri'],
            ['value' => 'bni', 'label' => 'BNI'],
            ['value' => 'dana', 'label' => 'DANA'],
            ['value' => 'gopay', 'label' => 'GoPay'],
            ['value' => 'ovo', 'label' => 'OVO'],
        ];
    }

    private function findOrder(string $orderNumber): Order
    {
        return Order::query()
            ->with(['items.product:id,name,slug', 'user:id,name,email'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();
    }

    private function serializeOrder(Order $order): array
    {
        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'status' => $order->status?->value,
            'subtotal' => (float) $order->subtotal,
            'shipping_cost' => (float) $order->shipping_cost,
            'total' => (float) $order->total,
            'payment_method' => $order->payment_method?->value,
            'recipient_name' => $order->recipient_name,
            'recipient_phone' => $order->recipient_phone,
            'shipping_address' => $order->shipping_address,
            'notes' => $order->notes,
            'whatsapp_sent_at' => $order->whatsapp_sent_at?->toIso8601String(),
            'created_at' => $order->created_at?->toIso8601String(),
            'expires_at' => $order->created_at?->copy()->addDay()->toIso8601String(),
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
        ];
    }

    private function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'ORD-' . now()->format('Ymd') . '-' . str_pad((string) random_int(1, 99999), 5, '0', STR_PAD_LEFT);
        } while (Order::query()->where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

    private function resolveVariant(?Product $product, string $type, ?string $value): ?ProductVariant
    {
        if (! $product || ! $value) {
            return null;
        }

        return $product->variants
            ->first(fn (ProductVariant $variant) => $variant->type?->value === $type && $variant->value === $value);
    }

    private function authorizeOrderAccess(Request $request, Order $order): void
    {
        if ($request->user()?->id && $request->user()?->id === $order->user_id) {
            return;
        }

        abort_unless(
            $request->session()->get('checkout.last_order_number') === $order->order_number,
            403,
        );
    }
}
