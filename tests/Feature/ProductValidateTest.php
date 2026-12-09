<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;

test('administrator can not create product with invalid data', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->from(route('products.create'))->post(route('products.store'), [
        'name' => '',
        'price' => -10,
        'description' => '',
        'category_ids' => [],
        'image' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
    ]);

    $response
        ->assertRedirect(route('products.create'))
        ->assertSessionHasErrors([
            'name',
            'price',
            'description',
            'category_ids',
            'image',
        ]);

    $this->assertDatabaseCount('products', 0);
});

test('administrator can not create product with non existing category', function () {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->from(route('products.create'))->post(route('products.store'), [
        'name' => 'Валидный товар',
        'price' => 1000,
        'description' => 'Валидное описание',
        'category_ids' => [999999],
    ]);

    $response
        ->assertRedirect(route('products.create'))
        ->assertSessionHasErrors(['category_ids.0']);

    $this->assertDatabaseCount('products', 0);
});

test('administrator can not update product with invalid data', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();
    $product = Product::factory()->create();
    $product->categories()->sync([$category->id]);

    $response = $this->actingAs($admin)->from(route('products.edit', $product))->patch(route('products.update', $product), [
        'name' => '',
        'price' => -1,
        'description' => '',
        'category_ids' => [],
    ]);

    $response
        ->assertRedirect(route('products.edit', $product))
        ->assertSessionHasErrors([
            'name',
            'price',
            'description',
            'category_ids',
        ]);

    expect($product->fresh()->name)->toBe($product->name);
});
