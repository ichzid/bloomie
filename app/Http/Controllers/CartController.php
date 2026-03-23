<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cart\AddToCartRequest;
use App\Http\Requests\Cart\UpdateCartItemRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    private const SESSION_KEY = 'cart.items';

    public function index(Request $request): Response
    {
        return Inertia::render('Cart/Index', $this->cartPageData($request));
    }

    public function add(AddToCartRequest $request): RedirectResponse
    {
        $product = Product::query()
            ->with(['primaryImage:id,product_id,path,is_primary', 'variants:id,product_id,type,value,price_modifier,stock'])
            ->active()
            ->findOrFail($request->integer('product_id'));

        $size = $request->string('variant_size')->trim()->value() ?: null;
        $color = $request->string('variant_color')->trim()->value() ?: null;

        $sizeVariant = $this->resolveVariant($product, 'size', $size);
        $colorVariant = $this->resolveVariant($product, 'color', $color);
        $stock = $this->availableStock($product, $sizeVariant, $colorVariant);
        $quantity = $request->integer('quantity');
        $key = $this->cartKey($product->id, $size, $color);

        $items = $this->sessionItems($request);
        $existingQuantity = data_get($items[$key] ?? [], 'quantity', 0);
        $newQuantity = $existingQuantity + $quantity;

        if ($stock < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Produk ini sedang tidak tersedia.',
            ]);
        }

        if ($newQuantity > $stock) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah melebihi stok yang tersedia untuk pilihan varian ini.',
            ]);
        }

        $unitPrice = (float) $product->price
            + (float) ($sizeVariant?->price_modifier ?? 0)
            + (float) ($colorVariant?->price_modifier ?? 0);

        $items[$key] = [
            'key' => $key,
            'product_id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'image' => $product->primaryImage?->path,
            'variant_size' => $size,
            'variant_color' => $color,
            'quantity' => $newQuantity,
            'price' => round($unitPrice, 2),
            'stock' => $stock,
        ];

        $request->session()->put(self::SESSION_KEY, $items);

        return redirect()->route('cart.index')
            ->with('success', "{$product->name} berhasil ditambahkan ke cart.");
    }

    public function update(UpdateCartItemRequest $request, string $key): RedirectResponse
    {
        $items = $this->sessionItems($request);
        abort_unless(isset($items[$key]), 404);

        $quantity = $request->integer('quantity');
        if ($quantity > data_get($items[$key], 'stock', 0)) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah melebihi stok yang tersedia.',
            ]);
        }

        $items[$key]['quantity'] = $quantity;
        $request->session()->put(self::SESSION_KEY, $items);

        return redirect()->route('cart.index')
            ->with('success', 'Jumlah item di cart berhasil diperbarui.');
    }

    public function remove(Request $request, string $key): RedirectResponse
    {
        $items = $this->sessionItems($request);
        abort_unless(isset($items[$key]), 404);

        $name = $items[$key]['name'];
        unset($items[$key]);

        $request->session()->put(self::SESSION_KEY, $items);

        return redirect()->route('cart.index')
            ->with('success', "{$name} dihapus dari cart.");
    }

    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SESSION_KEY);

        return redirect()->route('cart.index')
            ->with('success', 'Cart berhasil dikosongkan.');
    }

    private function cartPageData(Request $request): array
    {
        $items = collect($this->sessionItems($request))
            ->values()
            ->map(function (array $item): array {
                $item['subtotal'] = round($item['price'] * $item['quantity'], 2);

                return $item;
            });

        return [
            'cart' => [
                'items' => $items->values(),
                'summary' => $this->cartSummary($items),
            ],
        ];
    }

    private function cartSummary(?Collection $items = null): array
    {
        $items ??= collect();

        return [
            'unique_items' => $items->count(),
            'total_items' => $items->sum('quantity'),
            'subtotal' => round($items->sum('subtotal'), 2),
        ];
    }

    private function sessionItems(Request $request): array
    {
        return $request->session()->get(self::SESSION_KEY, []);
    }

    private function resolveVariant(Product $product, string $type, ?string $value): ?ProductVariant
    {
        if (! $value) {
            return null;
        }

        $variant = $product->variants
            ->first(fn (ProductVariant $item) => $item->type?->value === $type && $item->value === $value);

        if (! $variant) {
            throw ValidationException::withMessages([
                "variant_{$type}" => "Varian {$type} yang dipilih tidak valid.",
            ]);
        }

        return $variant;
    }

    private function availableStock(Product $product, ?ProductVariant $sizeVariant, ?ProductVariant $colorVariant): int
    {
        return collect([
            $product->stock,
            $sizeVariant?->stock,
            $colorVariant?->stock,
        ])->filter(fn ($stock) => $stock !== null)->min() ?? 0;
    }

    private function cartKey(int $productId, ?string $size, ?string $color): string
    {
        return md5($productId.($size ?? '').($color ?? ''));
    }
}
