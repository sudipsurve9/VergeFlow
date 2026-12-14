# TrackMate Lite Project Structure Analysis

## 📊 Database Architecture

### Main Database
- **Name**: `trackmate_lite`
- **Purpose**: Stores all company/client information, admin users, global settings
- **Connection**: Always available as `main_db` connection group

### Client Databases
- **Naming Pattern**: `trackmate_company_{company_id}`
- **Examples**: 
  - `trackmate_company_1`
  - `trackmate_company_2`
  - `trackmate_company_3`
- **Purpose**: Each client/company has their own isolated database for all business data

---

## 🔄 Database Selection Logic

The system dynamically selects the database based on multiple factors (in priority order):

### 1. API Authorization Header
```php
if (isset($all_header['Authorization'])) {
    $auth_token = str_replace("Bearer", "", $all_header['Authorization']);
    $decode_token = base64_decode($auth_token);
    $decode_token_arr = explode("_", $decode_token);
    $company_id = isset($decode_token_arr[1]) ? $decode_token_arr[1] : '';
    $database_name = "trackmate_company_" . $company_id;
}
```

### 2. Branding App Header
```php
if (isset($all_header['is_branding_app']) && $all_header['is_branding_app'] == 1) {
    $company_id = isset($_POST['company_id']) ? $_POST['company_id'] : 0;
    $database_name = "trackmate_company_" . $company_id;
}
```

### 3. Session Data
```php
if (isset($session_data['is_restrict']) && $session_data['is_restrict'] == 2) {
    $database_name = "trackmate_company_" . $session_data['com_id'];
}
```

### 4. GET Parameters
```php
// For cron jobs
if (isset($_GET['cron_company']) && $_GET['cron_company'] > 0) {
    $company_id = $_GET['cron_company'];
    $database_name = "trackmate_company_" . $company_id;
}

// For API calls
if (isset($_GET['api_company_id']) && $_GET['api_company_id'] > 0) {
    $company_id = $_GET['api_company_id'];
    $database_name = "trackmate_company_" . $company_id;
}

// For API tokens
if (isset($_GET['api_token']) && $_GET['api_token'] != '') {
    $token_data = base64_decode($_GET['api_token']);
    $token_arr = explode("_", $token_data);
    if (isset($token_arr[1]) && $token_arr[1] > 0) {
        $company_id = $token_arr[1];
        $database_name = "trackmate_company_" . $company_id;
    }
}
```

### 5. Default (Main Database)
```php
if (none of the above conditions match) {
    $database_name = "trackmate_lite"; // Main database
}
```

---

## 🗄️ Database Configuration

### Default Connection (Dynamic)
```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => $database_name, // Dynamically set based on context
    'dbdriver' => 'mysqli',
    // ... other settings
);
```

### Main Database Connection (Static)
```php
$db['main_db'] = array(
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'trackmate_lite', // Always main database
    'dbdriver' => 'mysqli',
    // ... other settings
);
```

**Usage**: When you need to access main database (e.g., to get company list), use `$this->db->database = 'main_db'`

---

## 📁 Project Structure

```
trackmate_lite/
├── application/
│   ├── config/
│   │   ├── database.php      # Dynamic DB selection logic
│   │   └── config.php
│   ├── controllers/
│   ├── models/
│   │   └── Global_model.php  # Base model with DB switching
│   ├── views/
│   └── ...
├── client_media/              # Client-specific media files
│   ├── company_2_2/
│   ├── company_4/
│   └── ...
├── system/                    # CodeIgniter core
└── index.php                  # Entry point with DB selection logic
```

---

## 🔑 Key Features

1. **Automatic Database Switching**: Based on company context
2. **Multiple Detection Methods**: Session, API token, GET params, headers
3. **Isolated Client Data**: Each company has completely separate database
4. **Main DB Access**: Always available via `main_db` connection
5. **Client Media**: Separate folders for each company's media files

---

## 🎯 How It Works

1. **Request comes in** → System checks multiple sources for `company_id`
2. **Company ID found** → Switches to `trackmate_company_{id}` database
3. **No Company ID** → Uses `trackmate_lite` (main database)
4. **Need main DB** → Explicitly use `main_db` connection group

---

## 📝 Database Naming Convention

- **Main**: `trackmate_lite`
- **Clients**: `trackmate_company_{id}` where `{id}` is the company ID from main database

---

## 🔄 Migration to VergeFlow

VergeFlow should follow the same pattern:
- **Main DB**: `vergeflow_main` (already exists)
- **Client DBs**: `vergeflow_company_{id}` or `vergeflow_client_{id}` (already exists but naming may differ)

**Current VergeFlow naming**: `vergeflow_client_{id}` or custom `database_name` field
**TrackMate naming**: `trackmate_company_{id}`

We should standardize to match trackmate pattern: `vergeflow_company_{id}`

