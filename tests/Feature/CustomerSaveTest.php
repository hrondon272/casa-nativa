<?php

use App\Models\Customer;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(RoleSeeder::class);
    $this->seller = User::factory()->create();
    $this->seller->roles()->attach(Role::where('name', 'Vendedor')->value('id'));

    $this->payload = fn(array $extra = []) => array_merge([
        'name' => 'Ana Prueba',
        'phone_country_code' => '57',
        'phone' => '3001112233',
        'addresses' => [],
    ], $extra);

    $this->address = fn(array $extra = []) => array_merge([
        'address' => 'Calle 1 # 2-3',
        'city' => 'Cúcuta',
        'is_default' => false,
    ], $extra);
});

it('crea un cliente sin direcciones y normaliza el teléfono', function () {
    $this->actingAs($this->seller)
        ->post(route('admin.customers.store'), ($this->payload)([
            'phone_country_code' => '+57',
            'phone' => '300 111-2233',
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.customers.index'));

    $this->assertDatabaseHas('customers', ['phone_country_code' => '57', 'phone' => '3001112233']);
});

it('marca como principal la primera dirección si no se elige ninguna', function () {
    $this->actingAs($this->seller)->post(route('admin.customers.store'), ($this->payload)([
        'addresses' => [($this->address)(), ($this->address)()],
    ]));

    expect(Customer::first()->addresses()->orderBy('id')->pluck('is_default')->all())
        ->toBe([true, false]);
});

it('respeta la dirección marcada como principal', function () {
    $this->actingAs($this->seller)->post(route('admin.customers.store'), ($this->payload)([
        'addresses' => [($this->address)(), ($this->address)(['is_default' => true])],
    ]));

    expect(Customer::first()->addresses()->orderBy('id')->pluck('is_default')->all())
        ->toBe([false, true]);
});

it('rechaza dos direcciones principales', function () {
    $this->actingAs($this->seller)
        ->post(route('admin.customers.store'), ($this->payload)([
            'addresses' => [
                ($this->address)(['is_default' => true]),
                ($this->address)(['is_default' => true]),
            ],
        ]))
        ->assertSessionHasErrors('addresses');

    expect(Customer::count())->toBe(0);
});

it('rechaza un teléfono repetido', function () {
    Customer::factory()->create(['phone' => '3001112233']);

    $this->actingAs($this->seller)
        ->post(route('admin.customers.store'), ($this->payload)())
        ->assertSessionHasErrors('phone');
});

it('actualiza, agrega y quita direcciones', function () {
    $customer = Customer::factory()->hasAddresses(2)->create();
    [$keep, $remove] = $customer->addresses()->orderBy('id')->get()->all();

    $this->actingAs($this->seller)
        ->put(route('admin.customers.update', $customer), ($this->payload)([
            'addresses' => [
                ($this->address)(['id' => $keep->id, 'city' => 'Pamplona']),
                ($this->address)(),
            ],
        ]))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('customer_addresses', ['id' => $keep->id, 'city' => 'Pamplona']);
    $this->assertDatabaseMissing('customer_addresses', ['id' => $remove->id]);
    expect($customer->addresses()->count())->toBe(2);
});

it('no permite usar la dirección de otro cliente', function () {
    $customer = Customer::factory()->create();
    $other = Customer::factory()->hasAddresses(1)->create();

    $this->actingAs($this->seller)
        ->put(route('admin.customers.update', $customer), ($this->payload)([
            'addresses' => [($this->address)(['id' => $other->addresses()->value('id')])],
        ]))
        ->assertSessionHasErrors('addresses.0.id');
});

it('impide crear clientes a un usuario sin rol', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('admin.customers.store'), ($this->payload)())
        ->assertForbidden();
});