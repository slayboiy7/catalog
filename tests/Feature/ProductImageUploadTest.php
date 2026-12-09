<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('administrator can create product with image', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($admin)->post(route('products.store'), [
        'name' => 'Товар с фото',
        'price' => 9900,
        'description' => 'Описание товара',
        'category_ids' => [$category->id],
        'image' => UploadedFile::fake()->image('product.jpg'),
    ]);

    $response->assertRedirect(route('catalog.index'));

    $product = Product::query()->where('name', 'Товар с фото')->firstOrFail();

    expect($product->image_path)->not->toBeNull();
    Storage::disk('public')->assertExists($product->image_path);
});

test('administrator can replace product image', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();
    $product = Product::factory()->create([
        'image_path' => UploadedFile::fake()->image('old.jpg')->store('products', 'public'),
    ]);

    $product->categories()->sync([$category->id]);
    $oldImagePath = $product->image_path;

    $response = $this->actingAs($admin)->patch(route('products.update', $product), [
        'name' => $product->name,
        'price' => $product->price,
        'description' => $product->description,
        'category_ids' => [$category->id],
        'image' => UploadedFile::fake()->image('new.jpg'),
    ]);

    $response->assertRedirect(route('catalog.index'));

    $product->refresh();

    expect($product->image_path)->not->toBe($oldImagePath);
    Storage::disk('public')->assertMissing($oldImagePath);
    Storage::disk('public')->assertExists($product->image_path);
});
