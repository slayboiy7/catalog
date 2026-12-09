<?php

use App\Models\Category;
use App\Models\Product;

test('catalog can be filtered by one or more categories', function () {
    $phones = Category::factory()->create(['name' => 'Телефоны']);
    $laptops = Category::factory()->create(['name' => 'Ноутбуки']);
    $tablets = Category::factory()->create(['name' => 'Планшеты']);

    $phoneProduct = Product::factory()->create([
        'name' => 'iPhone',
        'price' => 50000,
    ]);
    $phoneProduct->categories()->sync([$phones->id]);

    $laptopProduct = Product::factory()->create([
        'name' => 'MacBook',
        'price' => 120000,
    ]);
    $laptopProduct->categories()->sync([$laptops->id]);

    $tabletProduct = Product::factory()->create([
        'name' => 'iPad',
        'price' => 70000,
    ]);
    $tabletProduct->categories()->sync([$tablets->id]);

    $response = $this->get(route('catalog.index', ['category_ids' => [$phones->id, $tablets->id]]));

    $response->assertOk();
    $response->assertSee($phoneProduct->name);
    $response->assertSee($tabletProduct->name);
    $response->assertDontSee($laptopProduct->name);
});

test('catalog can be filtered by price range', function () {
    $category = Category::factory()->create();

    $cheapProduct = Product::factory()->create([
        'name' => 'Бюджетный товар',
        'price' => 1000,
    ]);
    $cheapProduct->categories()->sync([$category->id]);

    $middleProduct = Product::factory()->create([
        'name' => 'Средний товар',
        'price' => 5000,
    ]);
    $middleProduct->categories()->sync([$category->id]);

    $expensiveProduct = Product::factory()->create([
        'name' => 'Дорогой товар',
        'price' => 10000,
    ]);
    $expensiveProduct->categories()->sync([$category->id]);

    $response = $this->get(route('catalog.index', [
        'price_from' => 3000,
        'price_to' => 7000,
    ]));

    $response->assertOk();
    $response->assertDontSee($cheapProduct->name);
    $response->assertSee($middleProduct->name);
    $response->assertDontSee($expensiveProduct->name);
});
