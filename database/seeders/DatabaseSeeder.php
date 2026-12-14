<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class,
            ApiTypeSeeder::class,
        ]);

        // Demo catalog data stays local-only. Railway/Railpack may seed on boot.
        if (!app()->environment('production')) {
            $this->call([
                UserSeeder::class,
                CategorySeeder::class,
                ProductSeeder::class,
                Vault64ClientSeeder::class,
                Vault64HotWheelsSeeder::class,
            ]);
        }
    }
}
