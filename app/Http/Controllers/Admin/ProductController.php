<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductBadge;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Products/Index', [
            'products' => Product::query()
                ->with(['category:id,name', 'primaryImage:id,product_id,path'])
                ->latest()
                ->get()
                ->map(fn (Product $product) => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'price' => (float) $product->price,
                    'stock' => $product->stock,
                    'is_active' => $product->is_active,
                    'is_featured' => $product->is_featured,
                    'badge' => $product->badge?->value,
                    'category' => $product->category?->name,
                    'image' => $product->primaryImage?->path,
                ])
                ->values(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Products/Form', [
            'product' => null,
            'categories' => $this->categories(),
            'badgeOptions' => $this->badgeOptions(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $payload = $request->validated();

        $product = Product::create([
            'category_id' => $payload['category_id'],
            'name' => $payload['name'],
            'slug' => $payload['slug'] ?: Str::slug($payload['name']),
            'description' => $payload['description'] ?? null,
            'price' => $payload['price'],
            'stock' => $payload['stock'],
            'weight' => $payload['weight'],
            'is_active' => $request->boolean('is_active', true),
            'is_featured' => $request->boolean('is_featured'),
            'badge' => $payload['badge'] ?? null,
        ]);

        $this->syncVariants($product, collect($payload['variants'] ?? []));
        $this->syncImages($request, $product, true);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dibuat.');
    }

    public function edit(int $id): Response
    {
        $product = Product::query()
            ->with(['variants', 'images', 'category:id,name'])
            ->findOrFail($id);

        return Inertia::render('Admin/Products/Form', [
            'product' => [
                'id' => $product->id,
                'category_id' => $product->category_id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price' => (float) $product->price,
                'stock' => $product->stock,
                'weight' => $product->weight,
                'is_active' => $product->is_active,
                'is_featured' => $product->is_featured,
                'badge' => $product->badge?->value,
                'images' => $product->images->map(fn ($image) => [
                    'id' => $image->id,
                    'url' => $image->path,
                    'is_primary' => $image->is_primary,
                ])->values(),
                'variants' => $product->variants->map(fn ($variant) => [
                    'type' => $variant->type?->value,
                    'value' => $variant->value,
                    'price_modifier' => (float) $variant->price_modifier,
                    'stock' => $variant->stock,
                ])->values(),
            ],
            'categories' => $this->categories(),
            'badgeOptions' => $this->badgeOptions(),
        ]);
    }

    public function update(ProductRequest $request, int $id): RedirectResponse
    {
        $product = Product::query()->with('variants')->findOrFail($id);
        $payload = $request->validated();

        $product->update([
            'category_id' => $payload['category_id'],
            'name' => $payload['name'],
            'slug' => $payload['slug'] ?: Str::slug($payload['name']),
            'description' => $payload['description'] ?? null,
            'price' => $payload['price'],
            'stock' => $payload['stock'],
            'weight' => $payload['weight'],
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'badge' => $payload['badge'] ?? null,
        ]);

        $this->syncVariants($product, collect($payload['variants'] ?? []));
        $this->syncImages($request, $product, $request->boolean('replace_images'));

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $product = Product::query()->findOrFail($id);
        $product->clearMediaCollection('product-gallery');
        $product->images()->delete();
        $product->variants()->delete();
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function categories(): Collection
    {
        return Category::query()
            ->ordered()
            ->get(['id', 'name'])
            ->map(fn (Category $category) => [
                'id' => $category->id,
                'name' => $category->name,
            ])
            ->values();
    }

    private function badgeOptions(): array
    {
        return array_map(fn (ProductBadge $badge) => $badge->value, ProductBadge::cases());
    }

    private function syncVariants(Product $product, Collection $variants): void
    {
        $product->variants()->delete();

        $variants
            ->filter(fn (array $variant) => filled($variant['value'] ?? null))
            ->each(function (array $variant) use ($product): void {
                $product->variants()->create([
                    'type' => $variant['type'],
                    'value' => $variant['value'],
                    'price_modifier' => $variant['price_modifier'] ?? 0,
                    'stock' => $variant['stock'] ?? 0,
                ]);
            });
    }

    private function syncImages(ProductRequest $request, Product $product, bool $replace): void
    {
        if ($replace) {
            $product->clearMediaCollection('product-gallery');
            $product->images()->delete();
        }

        if (! $request->hasFile('images')) {
            return;
        }

        foreach ((array) $request->file('images') as $image) {
            $product
                ->addMedia($image)
                ->toMediaCollection('product-gallery');
        }

        $product->syncImagesFromMedia();
    }
}
