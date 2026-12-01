<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = Role::all();
        $users = User::factory()->count(10)->create();

        foreach ($users as $user) {
            $user->roles()->attach(
                $roles->random(rand(1, min(3, $roles->count())))->modelKeys()
            );
        }
    }
}
