<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Categories/Index', [
            'categories' => Category::query()
                ->withCount('products')
                ->ordered()
                ->get()
                ->map(fn (Category $category) => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'image' => $category->imageUrl(),
                    'is_active' => $category->is_active,
                    'sort_order' => $category->sort_order,
                    'products_count' => $category->products_count,
                ])
                ->values(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Categories/Form', [
            'category' => null,
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $payload = $request->validated();

        $category = Category::create([
            'name' => $payload['name'],
            'slug' => $payload['slug'] ?: Str::slug($payload['name']),
            'description' => $payload['description'] ?? null,
            'sort_order' => $payload['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($request->hasFile('image')) {
            $category
                ->addMediaFromRequest('image')
                ->toMediaCollection('category-image');

            $category->syncImageFromMedia();
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dibuat.');
    }

    public function edit(int $id): Response
    {
        $category = Category::query()->findOrFail($id);

        return Inertia::render('Admin/Categories/Form', [
            'category' => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'sort_order' => $category->sort_order,
                'is_active' => $category->is_active,
                'image' => $category->imageUrl(),
            ],
        ]);
    }

    public function update(CategoryRequest $request, int $id): RedirectResponse
    {
        $category = Category::query()->findOrFail($id);
        $payload = $request->validated();

        $category->update([
            'name' => $payload['name'],
            'slug' => $payload['slug'] ?: Str::slug($payload['name']),
            'description' => $payload['description'] ?? null,
            'sort_order' => $payload['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->boolean('remove_image')) {
            $category->clearMediaCollection('category-image');
            $category->syncImageFromMedia();
        }

        if ($request->hasFile('image')) {
            $category
                ->addMediaFromRequest('image')
                ->toMediaCollection('category-image');

            $category->syncImageFromMedia();
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $category = Category::query()->findOrFail($id);
        $category->clearMediaCollection('category-image');
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
