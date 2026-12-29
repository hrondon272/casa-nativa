<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('indica si el usuario es administrador', function (?string $roleName, bool $expected) {
    $user = User::factory()->create();

    if ($roleName) {
        $user->roles()->attach(Role::create(['name' => $roleName]));
    }

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertInertia(fn(Assert $page) => $page->where('auth.isAdmin', $expected));
})->with([
            'administrador' => ['Administrador', true],
            'vendedor' => ['Vendedor', false],
            'sin rol' => [null, false],
        ]);