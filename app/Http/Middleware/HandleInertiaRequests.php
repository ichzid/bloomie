<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $cartItems = collect($request->session()->get('cart.items', []));
        $wishlistProductIds = $request->user()
            ? $request->user()->wishlists()->pluck('product_id')->map(fn ($id) => (int) $id)->values()->all()
            : [];

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            'cart' => [
                'unique_items' => $cartItems->count(),
                'total_items' => $cartItems->sum('quantity'),
                'subtotal' => round($cartItems->sum(fn (array $item) => $item['price'] * $item['quantity']), 2),
            ],
            'wishlist' => [
                'product_ids' => $wishlistProductIds,
                'count' => count($wishlistProductIds),
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'shop' => [
                'name' => SiteSetting::value('shop.name', 'Bloome'),
                'tagline' => SiteSetting::value('shop.tagline', 'Flower Atelier'),
                'whatsapp_number' => SiteSetting::value('shop.whatsapp_number', '6281234567890'),
                'address' => SiteSetting::value('shop.address', 'Workshop bunga dengan sentuhan personal.'),
                'instagram' => SiteSetting::value('shop.instagram'),
                'facebook' => SiteSetting::value('shop.facebook'),
            ],
        ];
    }
}
