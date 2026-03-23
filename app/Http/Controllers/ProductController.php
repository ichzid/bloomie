<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductIndexRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request): Response
    {
        $filters = $request->validated();
        $selectedCategory = $filters['category'] ?? null;
        $selectedSort = $filters['sort'] ?? 'latest';

        $products = Product::query()
            ->with(['category:id,name,slug', 'primaryImage:id,product_id,path,is_primary'])
            ->active()
            ->when($selectedCategory, function (Builder $query, string $category): void {
                $query->whereHas('category', fn (Builder $categoryQuery) => $categoryQuery->where('slug', $category));
            });

        $this->applySort($products, $selectedSort);

        $paginatedProducts = $products
            ->paginate(12)
            ->withQueryString()
            ->through(fn (Product $product) => $this->transformProductCard($product));

        return Inertia::render('Products/Index', [
            'products' => $paginatedProducts,
            'filters' => [
                'category' => $selectedCategory,
                'sort' => $selectedSort,
            ],
            'categories' => $this->categoryFilterOptions(),
            'sortOptions' => $this->sortOptions(),
        ]);
    }

    public function show(string $slug): Response
    {
        $product = Product::query()
            ->with([
                'category:id,name,slug',
                'images:id,product_id,path,is_primary,sort_order',
                'variants:id,product_id,type,value,price_modifier,stock',
            ])
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::query()
            ->with(['category:id,name,slug', 'primaryImage:id,product_id,path,is_primary'])
            ->active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->latest()
            ->limit(4)
            ->get()
            ->map(fn (Product $related) => $this->transformProductCard($related));

        return Inertia::render('Products/Show', [
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => $product->description,
                'price' => (float) $product->price,
                'stock' => $product->stock,
                'weight' => $product->weight,
                'badge' => $product->badge?->value,
                'category' => [
                    'name' => $product->category->name,
                    'slug' => $product->category->slug,
                ],
                'images' => $product->images->map(fn ($image) => [
                    'id' => $image->id,
                    'url' => $image->path,
                    'is_primary' => $image->is_primary,
                ])->values(),
                'variants' => [
                    'sizes' => $product->variants
                        ->filter(fn ($variant) => $variant->type?->value === 'size')
                        ->values()
                        ->map(fn ($variant) => $this->transformVariant($variant)),
                    'colors' => $product->variants
                        ->filter(fn ($variant) => $variant->type?->value === 'color')
                        ->values()
                        ->map(fn ($variant) => $this->transformVariant($variant)),
                ],
            ],
            'relatedProducts' => $relatedProducts,
        ]);
    }

    public function featured(int $limit = 8): Collection
    {
        return Product::query()
            ->with(['category:id,name,slug', 'primaryImage:id,product_id,path,is_primary'])
            ->active()
            ->featured()
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn (Product $product) => $this->transformProductCard($product));
    }

    public function homepageData(): array
    {
        return [
            'featuredProducts' => $this->featured()->values(),
            'categories' => Category::query()
                ->active()
                ->ordered()
                ->withCount([
                    'products as active_products_count' => fn (Builder $query) => $query->where('is_active', true),
                ])
                ->get()
                ->map(fn (Category $category) => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'image' => $category->image,
                    'product_count' => $category->active_products_count,
                ])
                ->values(),
        ];
    }

    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name_asc' => $query->orderBy('name'),
            'name_desc' => $query->orderByDesc('name'),
            default => $query->latest(),
        };
    }

    private function categoryFilterOptions(): Collection
    {
        return Category::query()
            ->active()
            ->ordered()
            ->get(['id', 'name', 'slug'])
            ->map(fn (Category $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ])
            ->values();
    }

    private function sortOptions(): array
    {
        return [
            ['value' => 'latest', 'label' => 'Terbaru'],
            ['value' => 'price_asc', 'label' => 'Harga Termurah'],
            ['value' => 'price_desc', 'label' => 'Harga Tertinggi'],
            ['value' => 'name_asc', 'label' => 'Nama A-Z'],
            ['value' => 'name_desc', 'label' => 'Nama Z-A'],
        ];
    }

    private function transformProductCard(Product $product): array
    {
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

    private function transformVariant(object $variant): array
    {
        return [
            'id' => $variant->id,
            'value' => $variant->value,
            'price_modifier' => (float) $variant->price_modifier,
            'stock' => $variant->stock,
        ];
    }
}
