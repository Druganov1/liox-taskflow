<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        $roles = ['admin', 'editor', 'user']; // Define your roles here

        foreach ($roles as $roleName) {
            // Check if the role already exists
            if (!Role::where('name', $roleName)->exists()) {
                // Create the role
                Role::create(['name' => $roleName]);
            }
        }
    }
}
