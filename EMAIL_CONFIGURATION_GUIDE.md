# 📧 Production Email Configuration Guide

## Overview
This guide helps you configure a production email service for VergeFlow. The system needs to send emails for:
- Password resets
- Order confirmations
- User notifications
- Admin alerts
- System notifications

---

## 🚀 Quick Setup Options

### Option 1: SendGrid (Recommended - Easiest)

**Why SendGrid?**
- Free tier: 100 emails/day
- Easy setup
- Good deliverability
- Simple API key authentication

**Setup Steps:**

1. **Create SendGrid Account:**
   - Go to https://sendgrid.com
   - Sign up for free account
   - Verify your email

2. **Create API Key:**
   - Go to Settings → API Keys
   - Click "Create API Key"
   - Name it "VergeFlow Production"
   - Select "Full Access" or "Mail Send" permissions
   - Copy the API key (you won't see it again!)

3. **Verify Sender Identity:**
   - Go to Settings → Sender Authentication
   - Verify Single Sender or Domain
   - Follow the verification steps

4. **Update `.env` file:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=YOUR_SENDGRID_API_KEY_HERE
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="VergeFlow"
```

5. **Test Email:**
```bash
php artisan tinker
```
```php
Mail::raw('Test email from VergeFlow', function($m) {
    $m->to('your-email@example.com')->subject('VergeFlow Test');
});
```

---

### Option 2: Mailgun

**Why Mailgun?**
- Free tier: 5,000 emails/month for 3 months
- Good for high volume
- Advanced analytics
- Domain-based authentication

**Setup Steps:**

1. **Create Mailgun Account:**
   - Go to https://mailgun.com
   - Sign up for free account
   - Verify your email

2. **Add and Verify Domain:**
   - Go to Sending → Domains
   - Add your domain
   - Add DNS records (MX, TXT, CNAME)
   - Wait for verification (can take 24-48 hours)

3. **Get API Credentials:**
   - Go to Sending → API Keys
   - Copy your API Key

4. **Install Mailgun Package:**
```bash
composer require symfony/mailgun-mailer symfony/http-client
```

5. **Update `.env` file:**
```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your-domain.com
MAILGUN_SECRET=YOUR_MAILGUN_API_KEY
MAILGUN_ENDPOINT=api.mailgun.net
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="VergeFlow"
```

6. **Update `config/services.php`:**
```php
'mailgun' => [
    'domain' => env('MAILGUN_DOMAIN'),
    'secret' => env('MAILGUN_SECRET'),
    'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
],
```

---

### Option 3: AWS SES (Best for Scale)

**Why AWS SES?**
- Very cost-effective ($0.10 per 1,000 emails after free tier)
- Highly scalable
- Good for enterprise
- Requires AWS account

**Setup Steps:**

1. **Create AWS Account:**
   - Go to https://aws.amazon.com
   - Sign up (requires credit card, but free tier available)

2. **Set Up SES:**
   - Go to AWS Console → SES
   - Verify your email address or domain
   - Request production access (if needed)
   - Create IAM user with SES permissions

3. **Get AWS Credentials:**
   - Go to IAM → Users
   - Create user with "AmazonSESFullAccess" policy
   - Create access key
   - Save Access Key ID and Secret Access Key

4. **Install AWS SDK:**
```bash
composer require aws/aws-sdk-php
```

5. **Update `.env` file:**
```env
MAIL_MAILER=ses
AWS_ACCESS_KEY_ID=YOUR_AWS_ACCESS_KEY
AWS_SECRET_ACCESS_KEY=YOUR_AWS_SECRET_KEY
AWS_DEFAULT_REGION=us-east-1
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="VergeFlow"
```

6. **Update `config/mail.php`:**
```php
'ses' => [
    'key' => env('AWS_ACCESS_KEY_ID'),
    'secret' => env('AWS_SECRET_ACCESS_KEY'),
    'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
],
```

---

## ✅ Testing Email Configuration

### Method 1: Artisan Tinker
```bash
php artisan tinker
```
```php
use Illuminate\Support\Facades\Mail;

// Test basic email
Mail::raw('This is a test email from VergeFlow', function($m) {
    $m->to('your-email@example.com')
      ->subject('VergeFlow Email Test');
});

// Test with HTML
Mail::send('emails.test', ['name' => 'Test User'], function($m) {
    $m->to('your-email@example.com')
      ->subject('VergeFlow HTML Test');
});
```

### Method 2: Test Command
```bash
php artisan tinker
```
```php
// Test password reset email
$user = \App\Models\User::first();
\Illuminate\Support\Facades\Password::sendResetLink(['email' => $user->email]);
```

### Method 3: Create Test Route (Development Only)
Add to `routes/web.php` (remove in production):
```php
Route::get('/test-email', function() {
    try {
        Mail::raw('Test email from VergeFlow', function($m) {
            $m->to('your-email@example.com')->subject('Test');
        });
        return 'Email sent successfully!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
})->middleware('auth');
```

---

## 🔧 Troubleshooting

### Common Issues

**1. "Connection timeout" or "Could not connect to host"**
- Check firewall settings
- Verify SMTP host and port
- Try port 465 with SSL instead of 587 with TLS

**2. "Authentication failed"**
- Double-check username/password or API key
- For SendGrid: Make sure username is "apikey" (literal string)
- Verify API key has correct permissions

**3. "Emails going to spam"**
- Set up SPF, DKIM, and DMARC records
- Verify sender domain
- Use a proper "from" address (not no-reply@localhost)
- Avoid spam trigger words in subject/content

**4. "Rate limit exceeded"**
- Check your service tier limits
- Implement email queuing (recommended)
- Consider upgrading your plan

**5. "Domain not verified"**
- Complete domain verification process
- Wait 24-48 hours for DNS propagation
- Check DNS records are correct

---

## 📊 Email Service Comparison

| Feature | SendGrid | Mailgun | AWS SES |
|---------|----------|---------|---------|
| Free Tier | 100/day | 5,000/month (3 months) | 62,000/month (first year) |
| Paid Pricing | $19.95/month (40k) | $35/month (50k) | $0.10 per 1k |
| Setup Difficulty | ⭐ Easy | ⭐⭐ Medium | ⭐⭐⭐ Hard |
| Deliverability | ⭐⭐⭐ Good | ⭐⭐⭐ Good | ⭐⭐⭐⭐ Excellent |
| Analytics | ⭐⭐ Basic | ⭐⭐⭐ Advanced | ⭐⭐ Basic |
| Best For | Small-Medium | Medium-Large | Enterprise |

---

## 🎯 Recommended Setup for Production

**For Most Users:**
1. Start with **SendGrid** (easiest)
2. Upgrade to paid plan as you grow
3. Consider Mailgun if you need advanced features

**For High Volume:**
1. Use **AWS SES** for cost efficiency
2. Set up email queuing (Supervisor)
3. Monitor bounce/complaint rates

**For Enterprise:**
1. Use **AWS SES** or dedicated SMTP
2. Set up multiple sending domains
3. Implement email analytics
4. Set up bounce/complaint handling

---

## 📝 Production Checklist

- [ ] Email service account created
- [ ] Sender domain/email verified
- [ ] API keys/credentials saved securely
- [ ] `.env` file updated with correct values
- [ ] Test email sent successfully
- [ ] SPF/DKIM records configured (if using domain)
- [ ] Email queuing configured (recommended)
- [ ] Bounce/complaint handling set up
- [ ] Monitoring/alerting configured
- [ ] Email templates reviewed and tested

---

## 🔒 Security Best Practices

1. **Never commit `.env` file** - Use environment variables or secrets manager
2. **Rotate API keys regularly** - Every 90 days recommended
3. **Use least privilege** - Only grant necessary permissions
4. **Monitor usage** - Set up alerts for unusual activity
5. **Validate email addresses** - Prevent invalid emails from being sent
6. **Rate limit** - Implement rate limiting for email sending
7. **Log email activity** - Track all sent emails for audit

---

## 📞 Need Help?

1. **Check logs:** `tail -f storage/logs/laravel.log`
2. **Test connection:** Use tinker to test email sending
3. **Check service status:** Visit service provider's status page
4. **Review documentation:** Check Laravel Mail documentation
5. **Contact support:** Reach out to email service provider support

---

**Last Updated:** {{ date('Y-m-d') }}
**Next Review:** After email service is configured

