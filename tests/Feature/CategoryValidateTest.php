<?php

use App\Models\Category;
use App\Models\User;

test('administrator can not create category with invalid data', function () {
    $admin = User::factory()->admin()->create();
    Category::factory()->create(['name' => 'Смартфоны']);

    $response = $this->actingAs($admin)->from(route('categories.create'))->post(route('categories.store'), [
        'name' => 'Смартфоны',
    ]);

    $response
        ->assertRedirect(route('categories.create'))
        ->assertSessionHasErrors(['name']);

    $this->assertDatabaseCount('categories', 1);
});

test('administrator can keep the same category name on update', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create(['name' => 'Ноутбуки']);

    $response = $this->actingAs($admin)->from(route('categories.edit', $category))->patch(route('categories.update', $category), [
        'name' => 'Ноутбуки',
    ]);

    $response
        ->assertRedirect(route('categories.create'))
        ->assertSessionDoesntHaveErrors();

    expect($category->fresh()->name)->toBe('Ноутбуки');
});

test('administrator can not update category to existing name', function () {
    $admin = User::factory()->admin()->create();
    Category::factory()->create(['name' => 'Смартфоны']);
    $category = Category::factory()->create(['name' => 'Ноутбуки']);

    $response = $this->actingAs($admin)->from(route('categories.edit', $category))->patch(route('categories.update', $category), [
        'name' => 'Смартфоны',
    ]);

    $response
        ->assertRedirect(route('categories.edit', $category))
        ->assertSessionHasErrors(['name']);

    expect($category->fresh()->name)->toBe('Ноутбуки');
});
