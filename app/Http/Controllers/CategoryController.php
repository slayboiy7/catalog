<?php

namespace App\Http\Controllers;

use App\Models\Category;
use  App\Http\Requests\Category\StoreRequest;
use  App\Http\Requests\Category\UpdateRequest;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('catalog.categories.create', compact('categories'));
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Category::create($validated);

        return redirect()
            ->route('categories.create')
            ->with('status', 'Категория успешно добавлена');
    }

    public function edit(Category $category): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('catalog.categories.edit', compact('category', 'categories'));
    }

    public function update(UpdateRequest $request, Category $category): RedirectResponse
    {
        $validated = $request->validated();

        $category->update($validated);

        return redirect()
            ->route('categories.create')
            ->with('status', 'Категория успешно обновлена');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()
            ->route('categories.create')
            ->with('status', 'Категория успешно удалена');
    }


}
