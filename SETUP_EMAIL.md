# 📧 Quick Email Setup Guide

## 🚀 Fastest Setup: SendGrid (Recommended)

### Step 1: Create SendGrid Account (2 minutes)
1. Go to https://sendgrid.com
2. Click "Start for Free"
3. Sign up with your email
4. Verify your email address

### Step 2: Create API Key (1 minute)
1. In SendGrid dashboard, go to **Settings → API Keys**
2. Click **"Create API Key"**
3. Name it: `VergeFlow Production`
4. Select **"Full Access"** (or just "Mail Send" for security)
5. **Copy the API key immediately** (you won't see it again!)

### Step 3: Verify Sender (2 minutes)
1. Go to **Settings → Sender Authentication**
2. Click **"Verify a Single Sender"**
3. Fill in your details:
   - **From Email:** noreply@yourdomain.com (or your email)
   - **From Name:** VergeFlow
   - **Reply To:** support@yourdomain.com
4. Click **"Create"**
5. Check your email and click the verification link

### Step 4: Update .env File (1 minute)

Open your `.env` file and update these lines:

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

**Important:** 
- Replace `YOUR_SENDGRID_API_KEY_HERE` with the API key you copied
- Replace `noreply@yourdomain.com` with the email you verified
- The username must be exactly `apikey` (literal string)

### Step 5: Test Email (1 minute)

```bash
php artisan vergeflow:test-email your-email@example.com
```

Or test manually:
```bash
php artisan tinker
```
```php
Mail::raw('Test email from VergeFlow', function($m) {
    $m->to('your-email@example.com')->subject('VergeFlow Test');
});
```

---

## ✅ Verification Checklist

After setup, verify:
- [ ] SendGrid account created
- [ ] API key created and copied
- [ ] Sender email verified
- [ ] `.env` file updated with correct values
- [ ] Test email sent successfully
- [ ] Test email received (check spam folder)

---

## 🔧 Alternative: Mailgun Setup

### Step 1: Create Mailgun Account
1. Go to https://mailgun.com
2. Sign up for free account
3. Verify your email

### Step 2: Add Domain
1. Go to **Sending → Domains**
2. Click **"Add New Domain"**
3. Enter your domain
4. Add DNS records (MX, TXT, CNAME)
5. Wait for verification (24-48 hours)

### Step 3: Get API Key
1. Go to **Sending → API Keys**
2. Copy your API key

### Step 4: Install Package
```bash
composer require symfony/mailgun-mailer symfony/http-client
```

### Step 5: Update .env
```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your-domain.com
MAILGUN_SECRET=YOUR_MAILGUN_API_KEY
MAILGUN_ENDPOINT=api.mailgun.net
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="VergeFlow"
```

---

## 🆘 Troubleshooting

### "Connection timeout"
- Check firewall allows outbound port 587
- Try port 465 with SSL instead of 587 with TLS
- Verify SMTP host is correct

### "Authentication failed"
- Double-check API key is correct
- For SendGrid: Username must be exactly `apikey`
- Verify API key has correct permissions

### "Email not received"
- Check spam/junk folder
- Verify sender email is verified
- Check SendGrid activity logs
- Wait a few minutes (can take 1-5 minutes)

### "Rate limit exceeded"
- Check your SendGrid plan limits
- Free tier: 100 emails/day
- Consider upgrading plan

---

## 📊 Quick Comparison

| Service | Free Tier | Setup Time | Best For |
|---------|-----------|------------|----------|
| **SendGrid** | 100/day | 5 min | ⭐ Quick setup |
| **Mailgun** | 5,000/month | 30 min | Medium volume |
| **AWS SES** | 62,000/month | 1 hour | Enterprise |

**Recommendation:** Start with SendGrid for fastest setup!

---

## 🎯 Next Steps After Email Setup

1. Test password reset email
2. Test order confirmation email
3. Set up email queuing (recommended)
4. Monitor email delivery rates
5. Set up bounce/complaint handling

---

**Need Help?** Check `EMAIL_CONFIGURATION_GUIDE.md` for detailed instructions.

