<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles must exist before the administrator account can reference one.
        $this->call([
            PermissionSeeder::class,
            MasterDataSeeder::class,
        ]);
    }
}
