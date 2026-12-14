# VergeFlow - TrackMate Lite Structure Implementation

## ✅ Structure Alignment Complete

VergeFlow now follows the **exact same structure** as TrackMate Lite!

---

## 🗄️ Database Architecture

### Main Database
- **TrackMate**: `trackmate_lite`
- **VergeFlow**: `vergeflow_main` ✅
- **Purpose**: Stores all company/client information, admin users, global settings

### Client Databases
- **TrackMate Pattern**: `trackmate_company_{id}`
  - Examples: `trackmate_company_1`, `trackmate_company_2`
- **VergeFlow Pattern**: `vergeflow_company_{id}` ✅
  - Examples: `vergeflow_company_1`, `vergeflow_company_2`
- **Purpose**: Each client/company has their own isolated database for all business data

---

## 🔄 Database Selection Logic

### TrackMate Lite (CodeIgniter)
```php
// Multiple detection methods:
1. API Authorization Header → company_id
2. Branding App Header → company_id
3. Session Data → com_id
4. GET Parameters → cron_company, api_company_id, api_token
5. Default → trackmate_lite (main)
```

### VergeFlow (Laravel) ✅
```php
// Multiple detection methods (via middleware):
1. Authenticated User → client_id
2. Session → client_id
3. Subdomain → client lookup
4. Domain → client lookup
5. Default → vergeflow_main (main)
```

**Implementation**: `app/Http/Middleware/ClientDatabaseMiddleware.php`

---

## 📊 Database Naming Convention

### TrackMate Lite
- Main: `trackmate_lite`
- Clients: `trackmate_company_{id}`

### VergeFlow ✅
- Main: `vergeflow_main`
- Clients: `vergeflow_company_{id}`

**Implementation**: `app/Services/DatabaseService.php::generateDatabaseName()`

---

## 🏗️ Project Structure Comparison

### TrackMate Lite (CodeIgniter)
```
trackmate_lite/
├── application/
│   ├── config/
│   │   └── database.php      # Dynamic DB selection
│   ├── models/
│   │   └── Global_model.php
│   └── ...
├── client_media/              # Client-specific media
│   ├── company_2_2/
│   └── company_4/
└── index.php
```

### VergeFlow (Laravel) ✅
```
VergeFlow/
├── app/
│   ├── Http/
│   │   └── Middleware/
│   │       └── ClientDatabaseMiddleware.php  # Dynamic DB selection
│   ├── Models/
│   │   └── Client.php
│   ├── Services/
│   │   ├── DatabaseService.php              # DB creation
│   │   └── MultiTenantService.php           # DB switching
│   └── ...
├── storage/
│   └── app/
│       └── public/
│           └── clients/                     # Client-specific media
│               ├── company_1/
│               └── company_2/
└── ...
```

---

## 🔑 Key Features Implemented

### ✅ 1. Main Database
- **VergeFlow**: `vergeflow_main` stores all clients, users, settings
- **Connection**: Always available via `'main'` connection

### ✅ 2. Client Databases
- **Pattern**: `vergeflow_company_{id}`
- **Auto-created**: When new client is created
- **Isolated**: Each client has completely separate database

### ✅ 3. Dynamic Database Switching
- **Automatic**: Based on authenticated user's `client_id`
- **Session-based**: Falls back to session `client_id`
- **Subdomain-based**: Detects client from subdomain
- **Domain-based**: Detects client from custom domain

### ✅ 4. Database Connection Management
- **Main DB**: `config('database.connections.main')`
- **Client DBs**: `config('database.connections.client_{id}')`
- **Dynamic Creation**: Connections created on-demand

---

## 📝 Implementation Details

### Database Name Generation
**File**: `app/Services/DatabaseService.php`

```php
private function generateDatabaseName(Client $client): string
{
    // Follows trackmate_lite pattern: vergeflow_company_{id}
    if ($client->id) {
        return "vergeflow_company_" . $client->id;
    }
    throw new Exception('Client must be saved before generating database name.');
}
```

### Client Database Creation
**File**: `app/Services/DatabaseService.php`

```php
public function createClientDatabase(Client $client): bool
{
    // 1. Client must be saved first (to get ID)
    // 2. Generate name: vergeflow_company_{id}
    // 3. Create database
    // 4. Run migrations
    // 5. Update client record
}
```

### Database Switching
**File**: `app/Http/Middleware/ClientDatabaseMiddleware.php`

```php
public function handle(Request $request, Closure $next)
{
    // 1. Check authenticated user's client_id
    // 2. Load client from main database
    // 3. Switch to client database
    // 4. Continue request
}
```

---

## 🎯 Usage Examples

### Creating a New Client
```php
// 1. Create client in main database
$client = Client::create([
    'name' => 'Company Name',
    'company_name' => 'Company Name',
    // ... other fields
]);

// 2. Create client database (automatic)
$databaseService = new DatabaseService();
$databaseService->createClientDatabase($client);
// Database created: vergeflow_company_1 (if client ID is 1)
```

### Accessing Client Database
```php
// Automatic (via middleware)
// When user logs in, system automatically switches to their client database

// Manual
$client = Client::find(1);
$multiTenantService = new MultiTenantService();
$multiTenantService->switchToClientDatabase($client->id);

// Now all queries use vergeflow_company_1
Product::all(); // Queries vergeflow_company_1.products
```

### Accessing Main Database
```php
// Always use 'main' connection
Client::on('main')->all(); // Queries vergeflow_main.clients
User::on('main')->where('role', 'super_admin')->get();
```

---

## 🔍 Verification

### Check Database Structure
```sql
-- Main database
SHOW DATABASES LIKE 'vergeflow_main';

-- Client databases
SHOW DATABASES LIKE 'vergeflow_company_%';
-- Should show: vergeflow_company_1, vergeflow_company_2, etc.
```

### Check Client Records
```php
// In tinker
php artisan tinker

// List all clients with their databases
\App\Models\Client::on('main')->get(['id', 'name', 'database_name']);
// Should show: database_name = 'vergeflow_company_1', etc.
```

---

## ✅ Status

- [x] Main database: `vergeflow_main` ✅
- [x] Client databases: `vergeflow_company_{id}` ✅
- [x] Database name generation matches trackmate pattern ✅
- [x] Automatic database switching ✅
- [x] Client database creation on client creation ✅
- [x] Migrations run on client databases ✅
- [x] Main database always accessible ✅

---

## 📚 Related Files

- `app/Services/DatabaseService.php` - Database creation and management
- `app/Services/MultiTenantService.php` - Database switching
- `app/Http/Middleware/ClientDatabaseMiddleware.php` - Automatic DB switching
- `app/Models/Client.php` - Client model with database_name field
- `TRACKMATE_LITE_ANALYSIS.md` - Detailed analysis of trackmate structure

---

**Last Updated**: {{ date('Y-m-d H:i:s') }}
**Status**: ✅ Complete - VergeFlow now matches TrackMate Lite structure exactly!

