# TrackMate Lite Email Integration Analysis

## 📧 Email Configuration Structure

### Database Storage
**TrackMate Lite stores email configurations in the COMPANY database**, not the main database!

- **Main Database** (`trackmate_lite`): Stores company/client records
- **Company Databases** (`trackmate_company_1`, `trackmate_company_2`, etc.): Store email configurations

### Email Configuration Table Structure

**Table**: `email_configuration` (stored in each company database)

```sql
CREATE TABLE email_configuration (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    status TINYINT(1) DEFAULT 1,
    name VARCHAR(255) NOT NULL,              -- e.g., 'billing', 'operation', 'accounts'
    from_name VARCHAR(255) NOT NULL,         -- Display name
    email_id VARCHAR(255) NOT NULL,           -- SMTP username/email
    password VARCHAR(255) NOT NULL,           -- SMTP password
    email_host VARCHAR(255) NOT NULL,         -- e.g., 'smtp.gmail.com'
    email_port VARCHAR(255) NOT NULL,         -- e.g., '587'
    email_protocol VARCHAR(255) NOT NULL,    -- 'tls' or 'ssl'
    created_date DATETIME NOT NULL,
    created_by INT(11) NOT NULL,
    modified_date DATETIME NOT NULL,
    modified_by INT(11) NOT NULL
);
```

---

## 🔄 How It Works

### 1. Email Configuration Storage
- Each company database has its own `email_configuration` table
- Multiple email configurations can exist per company (e.g., billing, operations, accounts)
- Each configuration has a unique `id` and `name`

### 2. Email Sending Process

```php
// Function: send_email_msg($email_config_id, $subject, $body, $recipient_email, ...)
// Location: application/helpers/email_helper.php

// Step 1: Get email configuration from CURRENT company database
$qry = "SELECT * FROM email_configuration WHERE status IN(1) AND id='" . $email_config_id . "'";
$email_config_data = $CI->db->query($qry)->row_array();

// Step 2: Configure CodeIgniter Email library
$config['smtp_host'] = $email_config_data['email_host'];
$config['smtp_user'] = $email_config_data['email_id'];
$config['smtp_pass'] = $email_config_data['password'];
$config['smtp_port'] = $email_config_data['email_port'];
$config['smtp_crypto'] = $email_config_data['email_protocol'];

// Step 3: Send email
$CI->email->initialize($config);
$CI->email->from($from_email, $from_name);
$CI->email->to($recipient_email);
$CI->email->subject($subject);
$CI->email->message($body);
$CI->email->send();
```

### 3. Key Points

1. **Company-Specific**: Each company database has its own email configurations
2. **Multiple Configs**: A company can have multiple email configs (billing, operations, etc.)
3. **Selection by ID**: When sending, you specify which `email_config_id` to use
4. **Automatic Database Context**: Since database is already switched to company DB, querying `email_configuration` table automatically uses the correct database

---

## 📊 Comparison: TrackMate vs VergeFlow

### TrackMate Lite Approach
```
Main DB (trackmate_lite)
  └── clients table (company info only)

Company DB (trackmate_company_1)
  ├── email_configuration table (multiple configs)
  ├── trigger_email_setting table (email templates)
  └── All business data
```

**Advantages:**
- ✅ Complete isolation per company
- ✅ Multiple email configs per company
- ✅ Company can manage their own email settings
- ✅ No need to query main DB for email config

### VergeFlow Current Approach
```
Main DB (vergeflow_main)
  └── clients table (includes email config columns)

Company DB (vergeflow_company_1)
  └── Business data only
```

**Advantages:**
- ✅ Centralized management (super admin can see all)
- ✅ Simpler structure (one config per company)
- ✅ Easier to manage from admin panel

---

## 🔄 Recommendation: Align with TrackMate

To match TrackMate's structure exactly, we should:

1. **Move email config to company database**
   - Create `email_configuration` table in each company database
   - Remove email columns from `clients` table in main DB
   - Allow multiple email configs per company

2. **Update email sending logic**
   - Query `email_configuration` from current company database
   - Support multiple configs (select by ID or name)

3. **Update admin UI**
   - Show email configs from company database
   - Allow creating multiple configs per company

---

## 📝 TrackMate Email Configuration Fields

| Field | Type | Description | Example |
|-------|------|-------------|---------|
| `id` | INT | Primary key | 1 |
| `status` | TINYINT | Active/Inactive | 1 (active) |
| `name` | VARCHAR | Config name | 'billing', 'operations' |
| `from_name` | VARCHAR | Display name | 'Company Name' |
| `email_id` | VARCHAR | SMTP username | 'noreply@company.com' |
| `password` | VARCHAR | SMTP password | 'password123' |
| `email_host` | VARCHAR | SMTP host | 'smtp.gmail.com' |
| `email_port` | VARCHAR | SMTP port | '587' |
| `email_protocol` | VARCHAR | Encryption | 'tls' or 'ssl' |

---

## 🎯 Key Differences

| Feature | TrackMate | VergeFlow (Current) |
|---------|-----------|---------------------|
| **Storage Location** | Company DB | Main DB (clients table) |
| **Multiple Configs** | ✅ Yes | ❌ No (one per company) |
| **Config Selection** | By ID | Automatic (company-based) |
| **Isolation** | Complete | Partial (in main DB) |

---

## 💡 Implementation Options

### Option 1: Keep Current Structure (Simpler)
- ✅ Already implemented
- ✅ Easier to manage
- ✅ One config per company
- ❌ Not exactly like TrackMate

### Option 2: Match TrackMate Exactly
- ✅ Complete isolation
- ✅ Multiple configs per company
- ✅ Matches TrackMate structure
- ❌ More complex
- ❌ Requires migration

---

**Current Status**: VergeFlow uses a simpler approach (email config in main DB)
**TrackMate Approach**: Email config in company database with multiple configs support

