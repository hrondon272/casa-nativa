<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;

class RoleUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $role = Role::where('name', 'Administrador')->first();

        if (!$user || !$role) {
            return;
        }

        if ($user && $role) {
            $user->roles()->syncWithoutDetaching([
                $role->id => [
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
