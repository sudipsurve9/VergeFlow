<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Client;
use App\Models\Product;
use App\Models\User;
use App\Services\MultiTenantService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class SeedDemoData extends Command
{
    protected $signature = 'vergeflow:seed-demo';

    protected $description = 'Seed dummy users, categories, and products for the default store';

    public function handle(MultiTenantService $multiTenantService): int
    {
        $clientId = (int) env('DEFAULT_CLIENT_ID', 1);
        $adminPassword = Hash::make('Stark@0910');
        $demoPassword = Hash::make('password');

        $multiTenantService->switchToMainDatabase();

        $client = Client::on('main')->find($clientId);
        if (!$client) {
            $this->error("Client {$clientId} not found. Run vergeflow:bootstrap-default-store first.");
            return self::FAILURE;
        }

        $databaseName = $client->database_name ?: 'vergeflow_client_'.$clientId;
        $multiTenantService->setClientDatabaseConnection($client->id, $databaseName);
        $connection = $multiTenantService->getClientConnection($client->id);

        Client::on($connection)->updateOrCreate(
            ['id' => $client->id],
            [
                'name' => $client->name,
                'company_name' => $client->company_name,
                'contact_email' => $client->contact_email,
                'contact_phone' => $client->contact_phone,
                'subdomain' => $client->subdomain,
                'theme' => $client->theme,
                'primary_color' => $client->primary_color,
                'secondary_color' => $client->secondary_color,
                'is_active' => true,
                'database_name' => $databaseName,
            ]
        );

        User::on('main')->updateOrCreate(
            ['email' => 'superadmin@vergeflow.com'],
            [
                'name' => 'Super Administrator',
                'password' => $adminPassword,
                'role' => 'super_admin',
                'client_id' => null,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::on('main')->updateOrCreate(
            ['email' => 'admin@vergeflow.com'],
            [
                'name' => 'Store Admin',
                'password' => $adminPassword,
                'role' => 'admin',
                'client_id' => $client->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::on($connection)->updateOrCreate(
            ['email' => 'customer@vergeflow.com'],
            [
                'name' => 'Demo Customer',
                'password' => $demoPassword,
                'role' => 'user',
                'client_id' => $client->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $categories = [
            ['name' => 'Hot Wheels', 'slug' => 'hot-wheels', 'description' => 'Die-cast collectible cars.', 'image' => 'hot-wheels.svg'],
            ['name' => 'Track Sets', 'slug' => 'track-sets', 'description' => 'Tracks and playsets.', 'image' => 'track-sets.svg'],
            ['name' => 'Premium', 'slug' => 'premium', 'description' => 'Premium collector editions.', 'image' => 'premium.svg'],
        ];

        $categoryIds = [];
        foreach ($categories as $data) {
            $category = Category::on($connection)->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'image' => $data['image'],
                    'is_active' => true,
                    'client_id' => $client->id,
                ]
            );
            $categoryIds[$data['slug']] = $category->id;
        }

        $products = [
            ['name' => 'Redline Racer', 'slug' => 'redline-racer', 'sku' => 'HW-RED-001', 'price' => 499, 'category' => 'hot-wheels', 'image' => 'redline-racer.svg'],
            ['name' => 'Night Burner', 'slug' => 'night-burner', 'sku' => 'HW-NGT-002', 'price' => 549, 'category' => 'hot-wheels', 'image' => 'night-burner.svg'],
            ['name' => 'City Loop Track', 'slug' => 'city-loop-track', 'sku' => 'HW-TRK-001', 'price' => 1299, 'category' => 'track-sets', 'image' => 'city-loop-track.svg'],
            ['name' => 'Turbo Jump Set', 'slug' => 'turbo-jump-set', 'sku' => 'HW-TRK-002', 'price' => 1599, 'category' => 'track-sets', 'image' => 'turbo-jump-set.svg'],
            ['name' => 'Gold Chase Edition', 'slug' => 'gold-chase-edition', 'sku' => 'HW-PRM-001', 'price' => 2499, 'category' => 'premium', 'image' => 'gold-chase-edition.svg'],
            ['name' => 'Carbon Fiber GT', 'slug' => 'carbon-fiber-gt', 'sku' => 'HW-PRM-002', 'price' => 1899, 'category' => 'premium', 'image' => 'carbon-fiber-gt.svg'],
            ['name' => 'Muscle Thunderbolt', 'slug' => 'muscle-thunderbolt', 'sku' => 'HW-MSC-001', 'price' => 799, 'category' => 'hot-wheels', 'image' => 'muscle-thunderbolt.svg'],
            ['name' => 'Classic Roadster', 'slug' => 'classic-roadster', 'sku' => 'HW-CLS-001', 'price' => 599, 'category' => 'premium', 'image' => 'classic-roadster.svg'],
        ];

        foreach ($products as $data) {
            Product::on($connection)->updateOrCreate(
                ['sku' => $data['sku']],
                [
                    'name' => $data['name'],
                    'slug' => $data['slug'],
                    'description' => $data['name'].' — demo product for the VergeFlow storefront.',
                    'price' => $data['price'],
                    'sale_price' => null,
                    'stock_quantity' => 25,
                    'is_featured' => true,
                    'is_active' => true,
                    'category_id' => $categoryIds[$data['category']],
                    'client_id' => $client->id,
                    'image' => $data['image'],
                ]
            );
        }

        $this->info('Demo data seeded.');
        $this->line('Super Admin:  https://vergeflow-production.up.railway.app/super-admin/login');
        $this->line('  superadmin@vergeflow.com / Stark@0910');
        $this->line('Store Admin:  https://vergeflow-production.up.railway.app/admin/login');
        $this->line('  admin@vergeflow.com / Stark@0910');
        $this->line('Customer:     https://vergeflow-production.up.railway.app/login');
        $this->line('  customer@vergeflow.com / password');

        return self::SUCCESS;
    }
}
