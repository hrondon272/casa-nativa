<?php

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

const PASSWORD = 'Clave-Segura-2026!';
uses(RefreshDatabase::class);

beforeEach(fn() => $this->seed(RoleSeeder::class));

function roleId(string $name): int
{
    return Role::where('name', $name)->value('id');
}

function userWithRole(string $role): User
{
    $user = User::factory()->create();
    $user->roles()->attach(roleId($role));

    return $user;
}

function userData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Ana Pérez',
        'email' => 'ana@casanativa.test',
        'password' => PASSWORD,
        'password_confirmation' => PASSWORD,
        'roles' => [roleId('Vendedor')],
    ], $overrides);
}

it('permite al administrador crear un usuario verificado con roles', function () {
    $this->actingAs(userWithRole('Administrador'))
        ->post(route('admin.users.store'), userData())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.users.index'));

    $user = User::where('email', 'ana@casanativa.test')->firstOrFail();

    expect($user->hasVerifiedEmail())->toBeTrue()
        ->and($user->hasRole('Vendedor'))->toBeTrue()
        ->and(Hash::check(PASSWORD, $user->password))->toBeTrue();
});

it('exige al menos un rol', function () {
    $this->actingAs(userWithRole('Administrador'))
        ->post(route('admin.users.store'), userData(['roles' => []]))
        ->assertSessionHasErrors('roles');

    $this->assertDatabaseMissing('users', ['email' => 'ana@casanativa.test']);
});

it('actualiza roles y conserva la contraseña si va vacía', function () {
    $user = userWithRole('Vendedor');
    $password = $user->password;

    $this->actingAs(userWithRole('Administrador'))
        ->put(route('admin.users.update', $user), userData([
            'password' => '',
            'password_confirmation' => '',
            'roles' => [roleId('Asesor')],
        ]))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admin.users.index'));

    $user->refresh();

    expect($user->password)->toBe($password)
        ->and($user->roles()->pluck('name')->all())->toBe(['Asesor']);
});

it('impide que el administrador se quite su rol', function () {
    $admin = userWithRole('Administrador');

    $this->actingAs($admin)
        ->put(route('admin.users.update', $admin), userData([
            'email' => $admin->email,
            'password' => '',
            'password_confirmation' => '',
        ]))
        ->assertSessionHasErrors('roles');

    expect($admin->hasRole('Administrador'))->toBeTrue();
});

it('prohíbe crear usuarios a quien no es administrador', function () {
    $this->actingAs(userWithRole('Vendedor'))
        ->post(route('admin.users.store'), userData())
        ->assertForbidden();
});

it('permite eliminar a otro usuario', function () {
    $user = userWithRole('Vendedor');

    $this->actingAs(userWithRole('Administrador'))
        ->delete(route('admin.users.destroy', $user))
        ->assertRedirect(route('admin.users.index'));

    $this->assertModelMissing($user);
});

it('impide eliminarse a uno mismo', function () {
    $admin = userWithRole('Administrador');

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $admin))
        ->assertForbidden();

    $this->assertModelExists($admin);
});

it('impide que el último administrador borre su cuenta', function () {
    $admin = userWithRole('Administrador');

    $this->actingAs($admin)
        ->delete(route('profile.destroy'), ['password' => 'password'])
        ->assertSessionHasErrors('password');

    $this->assertModelExists($admin);
});