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

it('permite al administrador eliminar un cliente y lo audita', function () {
    $admin = ($this->userWith)('Administrador');
    $customer = Customer::factory()->hasAddresses(2)->create(['phone' => '3001112233']);

    $this->actingAs($admin)
        ->delete(route('admin.customers.destroy', $customer))
        ->assertRedirect(route('admin.customers.index'));

    $this->assertDatabaseMissing('customers', ['id' => $customer->id]);
    $this->assertDatabaseMissing('customer_addresses', ['customer_id' => $customer->id]);
    $this->assertDatabaseHas('deletion_audits', [
        'original_id' => $customer->id,
        'type' => 'customer',
        'phone' => '+573001112233',
        'deleted_by' => $admin->id,
    ]);
});

it('impide eliminar clientes a otros roles', function (string $role) {
    $customer = Customer::factory()->create();

    $this->actingAs(($this->userWith)($role))
        ->delete(route('admin.customers.destroy', $customer))
        ->assertForbidden();

    $this->assertDatabaseHas('customers', ['id' => $customer->id]);
    $this->assertDatabaseCount('deletion_audits', 0);
})->with(['Vendedor', 'Asesor']);

it('indica quién puede eliminar en el listado', function (string $role, bool $expected) {
    $this->actingAs(($this->userWith)($role))
        ->get(route('admin.customers.index'))
        ->assertInertia(fn($page) => $page->where('canDelete', $expected));
})->with([
            ['Administrador', true],
            ['Vendedor', false],
            ['Asesor', false],
        ]);