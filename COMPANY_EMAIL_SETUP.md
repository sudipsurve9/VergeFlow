# 📧 Company-Wise Email Configuration

VergeFlow now supports **per-company email configuration**! Each company/client can have their own email settings, or use the global default.

---

## 🎯 Features

- ✅ **Per-Company Email Settings** - Each company can have its own email service
- ✅ **Automatic Configuration** - Email settings are automatically applied based on company context
- ✅ **Fallback to Global** - If company doesn't have custom email, uses global `.env` settings
- ✅ **Multiple Services** - Support for SendGrid, Mailgun, AWS SES, and custom SMTP
- ✅ **Easy Setup** - Interactive command-line setup tool

---

## 🚀 Quick Setup

### Option 1: Interactive Setup (Recommended)

```bash
php artisan vergeflow:setup-email --interactive
```

This will:
1. Ask if you want to configure for a specific company or globally
2. If company: Show list of companies to choose from
3. Guide you through email service setup
4. Save configuration automatically
5. Optionally send a test email

### Option 2: Direct Company Setup

```bash
# List all companies first
php artisan tinker
>>> \App\Models\Client::all(['id', 'company_name']);

# Setup email for specific company (replace 1 with company ID)
php artisan vergeflow:setup-email --client=1
```

### Option 3: Manual Setup via Admin Panel

1. Go to Super Admin → Clients
2. Edit the company
3. Scroll to "Email Configuration" section
4. Fill in email settings
5. Enable "Use Custom Email Configuration"
6. Save

---

## 📋 Setup Steps for Company Email

### Step 1: Choose Company

```bash
php artisan vergeflow:setup-email --interactive
```

Select "Specific Company" and choose from the list.

### Step 2: Choose Email Service

- **SendGrid** (Recommended) - Easiest, 100 emails/day free
- **Mailgun** - 5,000 emails/month free (requires domain verification)
- **AWS SES** - Most cost-effective for high volume

### Step 3: Enter Credentials

The command will guide you through:
- API keys
- Sender email verification
- Configuration details

### Step 4: Test

The setup will automatically:
- Save configuration to the company
- Optionally send a test email
- Verify everything works

---

## 🔧 Manual Configuration

### Via Database

```php
$client = \App\Models\Client::find(1);

$client->update([
    'mail_enabled' => true,
    'mail_mailer' => 'smtp',
    'mail_host' => 'smtp.sendgrid.net',
    'mail_port' => 587,
    'mail_username' => 'apikey',
    'mail_password' => 'YOUR_SENDGRID_API_KEY',
    'mail_encryption' => 'tls',
    'mail_from_address' => 'noreply@company.com',
    'mail_from_name' => 'Company Name',
    'mail_service' => 'sendgrid',
    'mail_api_key' => 'YOUR_SENDGRID_API_KEY',
]);
```

### Via Tinker

```bash
php artisan tinker
```

```php
$client = \App\Models\Client::find(1);
$client->mail_enabled = true;
$client->mail_mailer = 'smtp';
$client->mail_host = 'smtp.sendgrid.net';
$client->mail_port = 587;
$client->mail_username = 'apikey';
$client->mail_password = 'YOUR_API_KEY';
$client->mail_encryption = 'tls';
$client->mail_from_address = 'noreply@company.com';
$client->mail_from_name = 'Company Name';
$client->mail_service = 'sendgrid';
$client->mail_api_key = 'YOUR_API_KEY';
$client->save();
```

---

## 🧪 Testing Company Email

### Test Specific Company Email

```bash
php artisan vergeflow:test-email your@email.com --client=1
```

Replace `1` with the company ID.

### Test in Code

```php
use App\Services\ClientMailService;
use App\Models\Client;

$client = Client::find(1);
$mailService = new ClientMailService();
$mailService->configureForClient($client);

// Now send email - it will use client's email config
Mail::raw('Test email', function($m) {
    $m->to('test@example.com')->subject('Test');
});
```

---

## 📊 How It Works

### Automatic Configuration

1. **Request comes in** → System identifies current company (from user, subdomain, or domain)
2. **Check company settings** → Does company have `mail_enabled = true`?
3. **Apply configuration** → If yes, use company email settings; if no, use global `.env` settings
4. **Send email** → Email is sent using the configured settings

### Priority Order

1. **Company-specific email** (if `mail_enabled = true`)
2. **Global email** (from `.env` file)

---

## 🔍 Checking Email Configuration

### Check Company Email Status

```bash
php artisan tinker
```

```php
$client = \App\Models\Client::find(1);

// Check if company has custom email
$client->hasCustomEmailConfig(); // true/false

// Get email configuration
$config = $client->getEmailConfig(); // array or null
```

### List All Companies with Email Configured

```php
$clients = \App\Models\Client::where('mail_enabled', true)->get(['id', 'company_name', 'mail_from_address']);
foreach ($clients as $client) {
    echo "{$client->id}: {$client->company_name} - {$client->mail_from_address}\n";
}
```

---

## 🎨 Admin UI (Coming Soon)

Super Admin panel will have:
- Email configuration section in client edit page
- Test email button
- Email status indicator
- Quick setup wizard

---

## 📝 Email Configuration Fields

| Field | Description | Example |
|-------|-------------|---------|
| `mail_enabled` | Enable company-specific email | `true` |
| `mail_mailer` | Mail driver | `smtp`, `mailgun`, `ses` |
| `mail_host` | SMTP host | `smtp.sendgrid.net` |
| `mail_port` | SMTP port | `587` |
| `mail_username` | SMTP username | `apikey` (for SendGrid) |
| `mail_password` | SMTP password/API key | `SG.xxx...` |
| `mail_encryption` | Encryption type | `tls`, `ssl` |
| `mail_from_address` | From email address | `noreply@company.com` |
| `mail_from_name` | From name | `Company Name` |
| `mail_service` | Email service | `sendgrid`, `mailgun`, `ses` |
| `mail_api_key` | Service API key | `SG.xxx...` |
| `mail_domain` | Domain (for Mailgun) | `company.com` |

---

## 🆘 Troubleshooting

### Company Email Not Working

1. **Check if enabled:**
   ```php
   $client->mail_enabled // Should be true
   ```

2. **Check configuration:**
   ```php
   $client->getEmailConfig() // Should return array
   ```

3. **Test email:**
   ```bash
   php artisan vergeflow:test-email your@email.com --client=1
   ```

4. **Check logs:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

### Fallback to Global Email

If company email fails, system automatically falls back to global `.env` email settings.

---

## 📚 Related Commands

```bash
# Setup email (interactive)
php artisan vergeflow:setup-email --interactive

# Setup email for specific company
php artisan vergeflow:setup-email --client=1

# Test email (global)
php artisan vergeflow:test-email your@email.com

# Test email (company-specific)
php artisan vergeflow:test-email your@email.com --client=1

# Check environment
php artisan vergeflow:check-environment
```

---

## ✅ Best Practices

1. **Test before enabling** - Always test company email before setting `mail_enabled = true`
2. **Use verified senders** - Verify sender email addresses in your email service
3. **Monitor delivery** - Check email service dashboards for delivery rates
4. **Set up bounce handling** - Configure bounce/complaint handling
5. **Use queues** - For production, use email queues to avoid timeouts

---

**Last Updated:** {{ date('Y-m-d') }}
**Version:** 1.0

