<?php

use App\Models\BusinessSetting;
use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function catalogUser(string $role): User
{
    $user = User::factory()->create();
    $user->roles()->attach(Role::firstOrCreate(['name' => $role]));

    return $user;
}

it('permite a todos los roles ver el catálogo', function (string $role) {
    $user = catalogUser($role);

    expect($user->can('viewAny', Product::class))->toBeTrue()
        ->and($user->can('viewAny', Category::class))->toBeTrue();
})->with(['Administrador', 'Vendedor', 'Asesor']);

it('permite al administrador gestionar el catálogo y la moneda', function () {
    $user = catalogUser('Administrador');

    expect($user->can('create', Product::class))->toBeTrue()
        ->and($user->can('update', Product::factory()->create()))->toBeTrue()
        ->and($user->can('create', Category::class))->toBeTrue()
        ->and($user->can('update', Category::factory()->create()))->toBeTrue()
        ->and($user->can('update', BusinessSetting::current()))->toBeTrue();
});

it('impide a vendedor y asesor modificar el catálogo y la moneda', function (string $role) {
    $user = catalogUser($role);

    expect($user->can('create', Product::class))->toBeFalse()
        ->and($user->can('update', Product::factory()->create()))->toBeFalse()
        ->and($user->can('create', Category::class))->toBeFalse()
        ->and($user->can('update', Category::factory()->create()))->toBeFalse()
        ->and($user->can('update', BusinessSetting::current()))->toBeFalse();
})->with(['Vendedor', 'Asesor']);

it('no permite eliminar productos ni categorías', function () {
    $user = catalogUser('Administrador');

    expect($user->can('delete', Product::factory()->create()))->toBeFalse()
        ->and($user->can('delete', Category::factory()->create()))->toBeFalse();
});