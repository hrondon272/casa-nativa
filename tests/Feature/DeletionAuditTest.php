<?php

use App\Models\DeletionAudit;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('audita la eliminación hecha por un administrador', function () {
    $admin = User::factory()->create();
    $admin->roles()->attach(Role::create(['name' => 'Administrador']));

    $user = User::factory()->create();
    $user->roles()->attach(Role::create(['name' => 'Vendedor']));

    $this->actingAs($admin)->delete(route('admin.users.destroy', $user));

    $audit = DeletionAudit::sole();

    expect($audit->original_id)->toBe($user->id)
        ->and($audit->roles)->toBe(['Vendedor'])
        ->and($audit->deleted_by)->toEqual($admin->id);
});

it('audita la eliminación desde el perfil', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->delete(route('profile.destroy'), ['password' => 'password']);

    $this->assertGuest();

    expect($user->fresh())->toBeNull()
        ->and(DeletionAudit::sole()->deleted_by)->toEqual($user->id);
});