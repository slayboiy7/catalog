<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;

test('ordinary user can view catalog but can not open product creation page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('catalog.index'))
        ->assertOk();

    $this->actingAs($user)
        ->get(route('products.create'))
        ->assertForbidden();
});

test('ordinary user can not open category creation page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('categories.create'))
        ->assertForbidden();
});

test('administrator can open product and category creation pages', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('products.create'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('categories.create'))
        ->assertOk();
});

test('ordinary user can not edit or delete products and categories', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $product = Product::factory()->create();
    $product->categories()->sync([$category->id]);

    $this->actingAs($user)
        ->get(route('products.edit', $product))
        ->assertForbidden();

    $this->actingAs($user)
        ->patch(route('products.update', $product), [
            'name' => 'Updated',
            'price' => 100,
            'description' => 'Updated description',
            'category_ids' => [$category->id],
        ])
        ->assertForbidden();

    $this->actingAs($user)
        ->delete(route('products.destroy', $product))
        ->assertForbidden();

    $this->actingAs($user)
        ->get(route('categories.edit', $category))
        ->assertForbidden();

    $this->actingAs($user)
        ->delete(route('categories.destroy', $category))
        ->assertForbidden();
});

test('administrator can update and delete products and categories', function () {
    $admin = User::factory()->admin()->create();
    $firstCategory = Category::factory()->create(['name' => 'Смартфоны']);
    $secondCategory = Category::factory()->create(['name' => 'Ноутбуки']);
    $product = Product::factory()->create([
        'name' => 'Старый товар',
    ]);
    $product->categories()->sync([$firstCategory->id]);

    $this->actingAs($admin)
        ->patch(route('products.update', $product), [
            'name' => 'Новый товар',
            'price' => 14999,
            'description' => 'Обновленное описание товара',
            'category_ids' => [$firstCategory->id, $secondCategory->id],
        ])
        ->assertRedirect(route('catalog.index'));

    expect($product->fresh()->name)->toBe('Новый товар');
    expect($product->fresh()->categories->pluck('id')->sort()->values()->all())
        ->toBe([$firstCategory->id, $secondCategory->id]);

    $this->actingAs($admin)
        ->patch(route('categories.update', $secondCategory), [
            'name' => 'Планшеты',
        ])
        ->assertRedirect(route('categories.create'));

    expect($secondCategory->fresh()->name)->toBe('Планшеты');

    $this->actingAs($admin)
        ->delete(route('products.destroy', $product))
        ->assertRedirect(route('catalog.index'));

    $this->assertDatabaseMissing('products', ['id' => $product->id]);

    $this->actingAs($admin)
        ->delete(route('categories.destroy', $secondCategory))
        ->assertRedirect(route('categories.create'));

    $this->assertDatabaseMissing('categories', ['id' => $secondCategory->id]);
});
