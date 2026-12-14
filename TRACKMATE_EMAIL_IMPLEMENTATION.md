# TrackMate Email Integration - Implementation Guide

## 🔍 Key Finding

**TrackMate Lite stores email configurations in COMPANY databases**, not the main database!

### TrackMate Structure
```
Main DB (trackmate_lite)
  └── clients table (company info only)

Company DB (trackmate_company_1)
  ├── email_configuration table ← Email configs stored HERE
  ├── trigger_email_setting table (email templates)
  └── All business data
```

### Current VergeFlow Structure
```
Main DB (vergeflow_main)
  └── clients table (includes email config columns) ← Currently here

Company DB (vergeflow_company_1)
  └── Business data only
```

---

## 📊 Email Configuration Table Structure

**Table**: `email_configuration` (in each company database)

```sql
CREATE TABLE email_configuration (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    status TINYINT(1) DEFAULT 1,              -- 1=Active, 2=Inactive, 3=Deleted
    name VARCHAR(255) NOT NULL,              -- Config name: 'billing', 'operations', 'accounts'
    from_name VARCHAR(255) NOT NULL,         -- Display name: 'Company Name'
    email_id VARCHAR(255) NOT NULL,          -- SMTP username/email: 'noreply@company.com'
    password VARCHAR(255) NOT NULL,          -- SMTP password
    email_host VARCHAR(255) NOT NULL,        -- SMTP host: 'smtp.gmail.com'
    email_port VARCHAR(255) NOT NULL,        -- SMTP port: '587'
    email_protocol VARCHAR(255) NOT NULL,    -- Encryption: 'tls' or 'ssl'
    created_date DATETIME NOT NULL,
    created_by INT(11) NOT NULL,
    modified_date DATETIME NOT NULL,
    modified_by INT(11) NOT NULL
);
```

---

## 🔄 How TrackMate Uses Email Config

### 1. Email Sending Function
```php
// Function: send_email_msg($email_config_id, $subject, $body, $recipient_email, ...)
// Location: application/helpers/email_helper.php

// Query from CURRENT company database (database already switched)
$qry = "SELECT * FROM email_configuration WHERE status IN(1) AND id='" . $email_config_id . "'";
$email_config_data = $CI->db->query($qry)->row_array();

// Configure and send
$config['smtp_host'] = $email_config_data['email_host'];
$config['smtp_user'] = $email_config_data['email_id'];
$config['smtp_pass'] = $email_config_data['password'];
$config['smtp_port'] = $email_config_data['email_port'];
$config['smtp_crypto'] = $email_config_data['email_protocol'];
```

### 2. Key Points
- ✅ **Multiple configs per company**: Can have 'billing', 'operations', 'accounts', etc.
- ✅ **Stored in company DB**: Complete isolation
- ✅ **Selected by ID**: When sending, specify which config to use
- ✅ **Automatic context**: Database already switched, so query uses company DB

---

## 🎯 Implementation Options

### Option A: Match TrackMate Exactly (Recommended)
- Create `email_configuration` table in each company database
- Remove email columns from `clients` table
- Support multiple email configs per company
- Query from company database when sending

### Option B: Hybrid Approach (Current + TrackMate)
- Keep email columns in `clients` table (for default config)
- Add `email_configuration` table in company DB (for multiple configs)
- Use company DB configs if available, fallback to main DB config

### Option C: Keep Current (Simpler)
- Email config in main DB (`clients` table)
- One config per company
- Simpler but not exactly like TrackMate

---

## 📝 Recommendation

**Implement Option A** to match TrackMate exactly:
1. Create migration for `email_configuration` table
2. Add to company database migrations
3. Update email service to query from company database
4. Update admin UI to manage configs in company database
5. Support multiple configs per company

---

**Status**: Analysis complete - Ready to implement TrackMate-style email configuration

