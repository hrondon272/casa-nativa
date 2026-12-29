<?php

use App\Models\Customer;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RoleSeeder::class);
    $this->userWith = function (string $role) {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $role)->value('id'));

        return $user;
    };
});

it('permite ver el listado a cada rol', function (string $role) {
    $this->actingAs(($this->userWith)($role))
        ->get(route('admin.customers.index'))
        ->assertOk();
})->with(['Administrador', 'Vendedor', 'Asesor']);

it('responde 403 a un usuario sin rol', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.customers.index'))
        ->assertForbidden();
});

it('busca por nombre o teléfono', function (string $search) {
    Customer::factory()->create(['name' => 'Zulema Prueba', 'phone' => '3001112233']);
    Customer::factory()->create(['name' => 'Otro Cliente', 'phone' => '3209998877']);

    $this->actingAs(($this->userWith)('Vendedor'))
        ->get(route('admin.customers.index', ['search' => $search]))
        ->assertInertia(fn($page) => $page
            ->component('admin/customers/Index', true)
            ->has('customers.data', 1)
            ->where('customers.data.0.name', 'Zulema Prueba'));
})->with(['Zulema', '300 111']);

it('indica si el usuario puede ver el enlace de clientes', function (?string $role, bool $expected) {
    $user = $role ? ($this->userWith)($role) : User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertInertia(fn($page) => $page->where('auth.canViewCustomers', $expected));
})->with([
            ['Administrador', true],
            ['Vendedor', true],
            ['Asesor', true],
            [null, false],
        ]);