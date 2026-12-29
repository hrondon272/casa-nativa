<?php

use App\Models\Customer;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use App\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(fn() => $this->seed(RoleSeeder::class));

test('permisos sobre clientes según el rol', function (string $role, bool $canDelete) {
    $user = User::factory()->create();
    $user->roles()->attach(Role::where('name', $role)->value('id'));
    $customer = Customer::factory()->create();

    expect($user->can('viewAny', Customer::class))->toBeTrue()
        ->and($user->can('view', $customer))->toBeTrue()
        ->and($user->can('create', Customer::class))->toBeTrue()
        ->and($user->can('update', $customer))->toBeTrue()
        ->and($user->can('delete', $customer))->toBe($canDelete);
})->with([
            ['Administrador', true],
            ['Vendedor', false],
            ['Asesor', false],
        ]);

test('un usuario sin rol no accede a clientes', function () {
    expect(User::factory()->create()->can('viewAny', Customer::class))->toBeFalse();
});