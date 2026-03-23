<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WishlistController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        $products = Wishlist::query()
            ->with([
                'product.category:id,name,slug',
                'product.primaryImage:id,product_id,path,is_primary',
            ])
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->map(fn (Wishlist $wishlist) => $this->transformProductCard($wishlist->product))
            ->filter()
            ->values();

        return Inertia::render('Wishlist/Index', [
            'products' => $products,
        ]);
    }

    public function toggle(Request $request, int $productId): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $product = Product::query()->active()->findOrFail($productId);

        $wishlist = Wishlist::query()->firstOrNew([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        $wishlisted = ! $wishlist->exists;

        if ($wishlisted) {
            $wishlist->save();
        } else {
            $wishlist->delete();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'wishlisted' => $wishlisted,
                'product_id' => $product->id,
            ]);
        }

        return back()->with(
            'success',
            $wishlisted
                ? 'Produk berhasil ditambahkan ke wishlist.'
                : 'Produk berhasil dihapus dari wishlist.',
        );
    }

    private function transformProductCard(?Product $product): ?array
    {
        if (! $product || ! $product->is_active) {
            return null;
        }

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => (float) $product->price,
            'stock' => $product->stock,
            'badge' => $product->badge?->value,
            'category' => [
                'name' => $product->category?->name,
                'slug' => $product->category?->slug,
            ],
            'image' => $product->primaryImage?->path,
        ];
    }
}
