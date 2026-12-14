<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Customer;
use App\Services\DatabaseService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Services\MultiTenantService;

class SuperAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('super_admin');
    }

    public function dashboard()
    {
        // Ensure we're using main database for global data
        $multiTenantService = app(\App\Services\MultiTenantService::class);
        $multiTenantService->switchToMainDatabase();
        
        // Get global stats from main database
        $stats = [
            'total_clients' => Client::count(),
            'active_clients' => Client::where('status', 'active')->count(),
            'total_users' => User::count(),
            'total_products' => 0,
            'total_orders' => 0,
            'total_customers' => 0,
        ];

        // Aggregate stats from all client databases
        $clients = Client::all();
        foreach ($clients as $client) {
            try {
                $multiTenantService->switchToClientDatabase($client->id);
                
                // Check if tables exist before querying
                if (\Schema::hasTable('products')) {
                    $stats['total_products'] += \DB::table('products')->count();
                }
                if (\Schema::hasTable('orders')) {
                    $stats['total_orders'] += \DB::table('orders')->count();
                }
                if (\Schema::hasTable('customers')) {
                    $stats['total_customers'] += \DB::table('customers')->count();
                }
            } catch (\Exception $e) {
                // Skip if client database doesn't exist or has issues
                \Log::warning("Could not connect to client {$client->id} database: " . $e->getMessage());
            }
        }
        
        // Switch back to main database
        $multiTenantService->switchToMainDatabase();
        
        $recent_clients = Client::latest()->take(5)->get();
        $recent_orders = collect(); // Empty collection since orders are in client DBs

        return view('super_admin.dashboard', compact('stats', 'recent_clients', 'recent_orders'));
    }

    public function clients()
    {
        // Ensure we're using main database for client records
        $multiTenantService = app(\App\Services\MultiTenantService::class);
        $multiTenantService->switchToMainDatabase();
        
        // Get clients without attempting to count related tables from main DB
        $clients = Client::latest()->paginate(15);
        
        // Add counts from client databases for each client
        foreach ($clients as $client) {
            try {
                $multiTenantService->switchToClientDatabase($client->id);
                
                // Get counts from client database
                $client->users_count = \Schema::hasTable('users') ? \DB::table('users')->count() : 0;
                $client->products_count = \Schema::hasTable('products') ? \DB::table('products')->count() : 0;
                $client->orders_count = \Schema::hasTable('orders') ? \DB::table('orders')->count() : 0;
                $client->customers_count = \Schema::hasTable('customers') ? \DB::table('customers')->count() : 0;
                
            } catch (\Exception $e) {
                // If client database doesn't exist or has issues, set counts to 0
                $client->users_count = 0;
                $client->products_count = 0;
                $client->orders_count = 0;
                $client->customers_count = 0;
                \Log::warning("Could not get counts for client {$client->id}: " . $e->getMessage());
            }
        }
        
        // Switch back to main database
        $multiTenantService->switchToMainDatabase();
        
        return view('super_admin.clients.index', compact('clients'));
    }

    public function createClient()
    {
        return view('super_admin.clients.create');
    }

    public function storeClient(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'contact_email' => 'required|email|unique:clients,contact_email',
            'contact_phone' => 'nullable|string|max:20',
            'domain' => 'nullable|string|unique:clients,domain',
            'subdomain' => 'nullable|string|unique:clients,subdomain',
            'address' => 'nullable|string',
            'primary_color' => 'nullable|string',
            'secondary_color' => 'nullable|string',
            'theme' => 'nullable|string',
        ]);

        // Create client record in main database first (to get ID)
        $client = Client::create($request->all());

        // Create dedicated database for the new client
        // Database name will follow trackmate_lite pattern: vergeflow_company_{id}
        $multiTenantService = new MultiTenantService();
        $databaseCreated = $multiTenantService->createClientDatabase($client);

        if ($databaseCreated) {
            $multiTenantService->switchToMainDatabase();

            $temporaryPassword = Str::password(12);
            $adminEmail = $request->contact_email;
            if (User::on('main')->where('email', $adminEmail)->exists()) {
                $adminEmail = 'admin+' . $client->id . '@vergeflow.com';
            }

            $adminUser = User::on('main')->create([
                'name' => $request->company_name . ' Admin',
                'email' => $adminEmail,
                'password' => Hash::make($temporaryPassword),
                'role' => 'admin',
                'client_id' => $client->id,
                'is_active' => true,
            ]);

            $message = 'Client and database created successfully. Admin login: ' . $adminUser->email . ' / ' . $temporaryPassword . ' — share this password once, then change it.';
        } else {
            $message = 'Client created but database creation failed. Please check logs and try again.';
        }

        return redirect()->route('super_admin.clients.index')
            ->with($databaseCreated ? 'success' : 'warning', $message);
    }

    public function editClient(Client $client)
    {
        return view('super_admin.clients.edit', compact('client'));
    }

    public function updateClient(Request $request, Client $client)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'contact_email' => 'required|email|unique:clients,contact_email,' . $client->id,
            'contact_phone' => 'nullable|string|max:20',
            'domain' => 'nullable|string|unique:clients,domain,' . $client->id,
            'subdomain' => 'nullable|string|unique:clients,subdomain,' . $client->id,
            'address' => 'nullable|string',
            'primary_color' => 'nullable|string',
            'secondary_color' => 'nullable|string',
            'theme' => 'nullable|string',
            // Email configuration
            'mail_enabled' => 'nullable|boolean',
            'mail_mailer' => 'nullable|string|max:255',
            'mail_host' => 'nullable|string|max:255',
            'mail_port' => 'nullable|integer|min:1|max:65535',
            'mail_username' => 'nullable|string|max:255',
            'mail_password' => 'nullable|string',
            'mail_encryption' => 'nullable|string|max:10',
            'mail_from_address' => 'nullable|email|max:255',
            'mail_from_name' => 'nullable|string|max:255',
            'mail_service' => 'nullable|string|max:255',
            'mail_api_key' => 'nullable|string',
            'mail_domain' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        
        // Handle mail_enabled checkbox
        $data['mail_enabled'] = $request->has('mail_enabled') ? true : false;
        
        // If mail_password is empty, don't update it (keep existing)
        if (empty($data['mail_password'])) {
            unset($data['mail_password']);
        } else {
            // If mail_password is provided and mail_service is sendgrid, also set mail_api_key
            if ($data['mail_service'] === 'sendgrid' && !empty($data['mail_password'])) {
                $data['mail_api_key'] = $data['mail_password'];
            }
        }

        $client->update($data);

        return redirect()->route('super_admin.clients.index')
            ->with('success', 'Client updated successfully.');
    }

    public function testClientEmail(Client $client)
    {
        if (!$client->mail_enabled || !$client->hasCustomEmailConfig()) {
            return redirect()->route('super_admin.clients.edit', $client)
                ->with('error', 'Email is not configured for this client. Please enable and configure email settings first.');
        }

        try {
            $mailService = new \App\Services\ClientMailService();
            $mailService->configureForClient($client);

            // Send test email to super admin
            \Illuminate\Support\Facades\Mail::raw(
                "This is a test email from VergeFlow.\n\nCompany: {$client->company_name}\n\nIf you receive this, the email configuration is working correctly!\n\nSent at: " . now()->toDateTimeString(),
                function($message) use ($client) {
                    $message->to(auth()->user()->email)
                            ->subject("VergeFlow Email Test - {$client->company_name}");
                }
            );

            return redirect()->route('super_admin.clients.edit', $client)
                ->with('success', 'Test email sent successfully to ' . auth()->user()->email . '. Please check your inbox.');
        } catch (\Exception $e) {
            return redirect()->route('super_admin.clients.edit', $client)
                ->with('error', 'Failed to send test email: ' . $e->getMessage());
        }
    }

    public function deleteClient(Client $client)
    {
        $multiTenantService = new MultiTenantService();
        
        // Delete the entire client database (this removes all client data)
        $databaseDeleted = $multiTenantService->deleteClientDatabase($client->id);
        
        if ($databaseDeleted) {
            // Delete the client record from main database
            $client->delete();
            $message = 'Client and all associated data deleted successfully.';
            $type = 'success';
        } else {
            $message = 'Failed to delete client database. Please check logs and try again.';
            $type = 'error';
        }

        return redirect()->route('super_admin.clients.index')
            ->with($type, $message);
    }

    public function users()
    {
        $users = User::with('client')->latest()->paginate(15);
        return view('super_admin.users.index', compact('users'));
    }

    public function createUser()
    {
        $clients = Client::all();
        return view('super_admin.users.create', compact('clients'));
    }

    public function storeUser(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:user,admin,super_admin',
            'client_id' => 'nullable|exists:clients,id',
        ];

        $request->validate($rules);

        // TrackMate-style: Super admins should NOT have client_id (system-level)
        // Company admins MUST have client_id (company-level)
        $clientId = null;
        if ($request->role === 'super_admin') {
            // Super admin: no client_id (system-level access)
            $clientId = null;
        } elseif ($request->role === 'admin') {
            // Company admin: MUST have client_id
            if (!$request->client_id) {
                return back()->withInput()
                    ->with('error', 'Admin users must be assigned to a company. Please select a client.');
            }
            $clientId = $request->client_id;
        } else {
            // Regular user: client_id is optional but recommended
            $clientId = $request->client_id;
        }

        // Super admin users should be stored in main database
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'client_id' => $clientId,
        ];

        if ($request->role === 'super_admin') {
            // Store super admin in main database
            User::on('main')->create($userData);
        } else {
            // Store other users (they'll be in their respective client databases)
            // But we also need a record in main database for authentication
            User::on('main')->create($userData);
        }

        return redirect()->route('super_admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function editUser($id)
    {
        $user = User::on('main')->findOrFail($id);
        $clients = Client::on('main')->where('is_active', true)->orderBy('name')->get();
        return view('super_admin.users.edit', compact('user', 'clients'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::on('main')->findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|in:user,admin,super_admin',
            'client_id' => 'nullable|exists:clients,id',
        ];

        $request->validate($rules);

        // TrackMate-style: Super admins should NOT have client_id (system-level)
        // Company admins MUST have client_id (company-level)
        $clientId = null;
        if ($request->role === 'super_admin') {
            // Super admin: no client_id (system-level access)
            $clientId = null;
        } elseif ($request->role === 'admin') {
            // Company admin: MUST have client_id
            if (!$request->client_id) {
                return back()->withInput()
                    ->with('error', 'Admin users must be assigned to a company. Please select a client.');
            }
            $clientId = $request->client_id;
        } else {
            // Regular user: client_id is optional but recommended
            $clientId = $request->client_id;
        }

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'client_id' => $clientId,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        return redirect()->route('super_admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function deleteUser($id)
    {
        $user = User::on('main')->findOrFail($id);

        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->route('super_admin.users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        // Prevent deleting the last super admin
        if ($user->role === 'super_admin') {
            $superAdminCount = User::on('main')->where('role', 'super_admin')->count();
            if ($superAdminCount <= 1) {
                return redirect()->route('super_admin.users.index')
                    ->with('error', 'Cannot delete the last super admin user.');
            }
        }

        $user->delete();

        return redirect()->route('super_admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    public function systemSettings()
    {
        $settings = [
            'site_name' => \App\Models\Setting::where('key', 'site_name')->value('value') ?? 'VergeFlow',
            'site_description' => \App\Models\Setting::where('key', 'site_description')->value('value') ?? 'Multi-client e-commerce platform',
            'mail_from_address' => \App\Models\Setting::where('key', 'mail_from_address')->value('value') ?? 'noreply@vergeflow.com',
            'mail_from_name' => \App\Models\Setting::where('key', 'mail_from_name')->value('value') ?? 'VergeFlow',
            'session_lifetime' => \App\Models\Setting::where('key', 'session_lifetime')->value('value') ?? 120,
            'password_min_length' => \App\Models\Setting::where('key', 'password_min_length')->value('value') ?? 8,
            'max_clients' => \App\Models\Setting::where('key', 'max_clients')->value('value') ?? 100,
            'default_client_theme' => \App\Models\Setting::where('key', 'default_client_theme')->value('value') ?? 'modern',
            'log_retention_days' => \App\Models\Setting::where('key', 'log_retention_days')->value('value') ?? 30,
            'require_password_complexity' => (bool) \App\Models\Setting::where('key', 'require_password_complexity')->value('value'),
            'enable_two_factor' => (bool) \App\Models\Setting::where('key', 'enable_two_factor')->value('value'),
            'auto_create_admin' => \App\Models\Setting::where('key', 'auto_create_admin')->value('value') ?? '1',
            'allow_client_customization' => \App\Models\Setting::where('key', 'allow_client_customization')->value('value') ?? '1',
            'maintenance_mode' => (bool) \App\Models\Setting::where('key', 'maintenance_mode')->value('value'),
        ];

        return view('super_admin.settings', compact('settings'));
    }

    public function updateSystemSettings(Request $request)
    {
        $data = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_description' => 'nullable|string|max:255',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required|string|max:255',
            'session_lifetime' => 'required|integer|min:30|max:1440',
            'password_min_length' => 'required|integer|min:6|max:20',
            'max_clients' => 'required|integer|min:1|max:1000',
            'default_client_theme' => 'required|string|max:50',
            'log_retention_days' => 'required|integer|min:7|max:365',
        ]);

        $data['require_password_complexity'] = $request->boolean('require_password_complexity') ? '1' : '0';
        $data['enable_two_factor'] = $request->boolean('enable_two_factor') ? '1' : '0';
        $data['auto_create_admin'] = $request->boolean('auto_create_admin') ? '1' : '0';
        $data['allow_client_customization'] = $request->boolean('allow_client_customization') ? '1' : '0';
        $data['maintenance_mode'] = $request->boolean('maintenance_mode') ? '1' : '0';

        foreach ($data as $key => $value) {
            \App\Models\Setting::updateOrCreate(
                ['key' => $key],
                ['value' => (string) $value, 'label' => str_replace('_', ' ', $key)]
            );
        }

        return redirect()->route('super_admin.settings')->with('success', 'System settings updated.');
    }

    public function templates()
    {
        $current = \App\Models\Setting::where('key', 'site_layout')->value('value') ?? 'layouts.app_modern';

        $descriptions = [
            'layouts.app' => 'Standard Shopify layout — announcement bar, search header, category nav, 4-column footer.',
            'layouts.app_modern' => 'Sleek dark neon theme with full e-commerce navigation (unique VergeFlow design).',
            'layouts.app_classic' => 'Centered serif logo stack with uppercase inline nav and minimal footer.',
            'layouts.app_apparel' => 'Editorial overlay header on hero, horizontal pill categories, lookbook footer.',
            'layouts.app_webshop' => 'Dual promo bars, marketplace search header, category icon grid navigation.',
            'layouts.app_neon' => 'Fixed left sidebar navigation with neon glow — gaming-style split layout.',
            'layouts.app_furniture' => 'Spacious mega header with room-by-room nav and showroom footer banner.',
            'layouts.app_gadgetpro' => 'Compact single-row tech header with category tabs and minimal footer.',
            'layouts.app_ecomarket' => 'Wave-shaped eco header, horizontal category cards, sustainability badges.',
            'layouts.app_beauty' => 'Floating pill-shaped header, soft gradient background, newsletter-focused footer.',
            'layouts.app_urban' => 'Bold split header — oversized brand name, streetwear grid footer.',
            'layouts.app_boutique' => 'Narrow vintage boutique — letter-spaced logo, pipe-separated nav.',
            'layouts.app_kids' => 'Playful rounded header, bubble category buttons, dotted background.',
            'layouts.app_supermart' => 'Supermarket utility bar, persistent category sidebar on every page.',
            'layouts.app_crafted' => 'Asymmetric artisan header with hand-drawn nav and story footer.',
            'layouts.app_luxury' => 'Black & gold minimal header, icon-only actions, uppercase letter-spaced nav.',
            'layouts.app_techminimal' => 'Ultra-minimal single-line header, max whitespace, one-line footer.',
            'layouts.app_sushi' => 'Restaurant-style menu nav, hours bar, reservation CTA footer.',
        ];

        $themes = collect(\App\Services\ThemeLayoutResolver::REGISTERED_LAYOUTS)
            ->map(fn ($name, $slug) => [
                'slug' => $slug,
                'name' => $name,
                'description' => $descriptions[$slug] ?? 'VergeFlow storefront theme.',
                'preview' => asset('images/themes/'.str_replace(['layouts.app_', 'layouts.app'], ['', 'default'], $slug).'.png'),
                'production_ready' => \App\Services\ThemeLayoutResolver::isProductionReady($slug),
            ])
            ->values()
            ->all();

        return view('super_admin.templates.index', compact('current', 'themes'));
    }

    public function updateTemplate(Request $request)
    {
        $request->validate([
            'layout' => ['required', 'string', \Illuminate\Validation\Rule::in(array_keys(\App\Services\ThemeLayoutResolver::REGISTERED_LAYOUTS))],
        ]);
        
        \App\Models\Setting::updateOrCreate(
            ['key' => 'site_layout'],
            [
                'value' => $request->layout,
                'label' => 'Site Layout',
            ]
        );
        
        return redirect()->back()->with('success', 'Site template updated successfully!');
    }
}
