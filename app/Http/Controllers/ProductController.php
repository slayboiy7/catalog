<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Http\Requests\Product\StoreRequest;
use App\Http\Requests\Product\UpdateRequest;

class ProductController extends Controller
{


    public function index(): View
    {
        $filters = request()->validate([
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
            'price_from' => ['nullable', 'numeric', 'min:0'],
            'price_to' => ['nullable', 'numeric', 'min:0'],
        ]);

        $products = Product::query()
            ->with('categories')
            ->when($filters['category_ids'] ?? null, fn ($query, $categoryIds) => $query->whereHas('categories', fn ($categoryQuery) => $categoryQuery->whereIn('categories.id', $categoryIds)))
            ->when($filters['price_from'] ?? null, fn ($query, $priceFrom) => $query->where('price', '>=', $priceFrom))
            ->when($filters['price_to'] ?? null, fn ($query, $priceTo) => $query->where('price', '<=', $priceTo))
            ->latest()
            ->distinct()
            ->paginate(6)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        return view('catalog.index', compact('products', 'categories', 'filters'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('catalog.create', compact('categories'));
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $product = Product::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'],
            'image_path' => $request->file('image')?->store('products', 'public'),
        ]);

        $product->categories()->sync($validated['category_ids']);

        return redirect()
            ->route('catalog.index')
            ->with('status', 'Товар успешно добавлен');
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('catalog.edit', compact('product', 'categories'));
    }

    public function update(UpdateRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();
        $imagePath = $product->image_path;

        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'description' => $validated['description'],
            'image_path' => $imagePath,
        ]);

        $product->categories()->sync($validated['category_ids']);

        return redirect()
            ->route('catalog.index')
            ->with('status', 'Товар успешно обновлен');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()
            ->route('catalog.index')
            ->with('status', 'Товар успешно удален');
    }
}
