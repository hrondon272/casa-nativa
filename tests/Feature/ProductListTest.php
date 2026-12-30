<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->user->roles()->attach(Role::firstOrCreate(['name' => 'Vendedor']));
});

it('redirige a los invitados', function () {
    $this->get(route('admin.products.index'))->assertRedirect(route('login'));
});

it('prohíbe el acceso a un usuario sin rol', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.products.index'))
        ->assertForbidden();
});

it('busca por nombre o SKU', function (string $search) {
    Product::factory()->create(['name' => 'Mesa roble', 'sku' => 'MES-001']);
    Product::factory()->create(['name' => 'Silla pino', 'sku' => 'SIL-001']);

    $this->actingAs($this->user)
        ->get(route('admin.products.index', ['search' => $search]))
        ->assertInertia(fn(Assert $page) => $page
            ->component('admin/products/Index', false)
            ->has('products.data', 1)
            ->where('products.data.0.sku', 'MES-001'));
})->with(['roble', 'MES-']);

it('filtra por categoría', function () {
    $category = Category::factory()->create();
    $product = Product::factory()->create();
    $product->categories()->attach($category);
    Product::factory()->create();

    $this->actingAs($this->user)
        ->get(route('admin.products.index', ['category' => $category->id]))
        ->assertInertia(fn(Assert $page) => $page
            ->has('products.data', 1)
            ->where('products.data.0.id', $product->id)
            ->where('currency', 'COP'));
});