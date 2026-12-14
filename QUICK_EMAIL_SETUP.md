# ⚡ Quick Email Setup - 5 Minutes

## 🎯 Recommended: SendGrid (Easiest & Fastest)

### Why SendGrid?
- ✅ Free tier: 100 emails/day
- ✅ 5-minute setup
- ✅ No domain verification needed (single sender)
- ✅ Great deliverability
- ✅ Easy to use

---

## 📋 Step-by-Step Setup

### Step 1: Create SendGrid Account (2 min)
1. Visit: **https://sendgrid.com**
2. Click **"Start for Free"**
3. Sign up with your email
4. Verify your email (check inbox)

### Step 2: Create API Key (1 min)
1. In SendGrid dashboard → **Settings** → **API Keys**
2. Click **"Create API Key"**
3. Name: `VergeFlow Production`
4. Permissions: **"Full Access"** (or "Mail Send" for security)
5. **COPY THE API KEY** (shown only once!)

### Step 3: Verify Sender Email (2 min)
1. Go to **Settings** → **Sender Authentication**
2. Click **"Verify a Single Sender"**
3. Fill in:
   - **From Email:** `noreply@yourdomain.com` (or your email)
   - **From Name:** `VergeFlow`
   - **Reply To:** `support@yourdomain.com`
4. Click **"Create"**
5. Check your email and click verification link

### Step 4: Update .env File (1 min)

Open your `.env` file and find the `MAIL_*` section. Replace it with:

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

**Replace:**
- `YOUR_SENDGRID_API_KEY_HERE` → Your actual API key
- `noreply@yourdomain.com` → Your verified sender email

**Important:** The `MAIL_USERNAME` must be exactly `apikey` (literal string, not your username)

### Step 5: Clear Config Cache
```bash
php artisan config:clear
```

### Step 6: Test Email
```bash
php artisan vergeflow:test-email your-email@example.com
```

---

## 🛠️ Interactive Setup (Alternative)

If you prefer guided setup:
```bash
php artisan vergeflow:setup-email --interactive
```

This will walk you through each step!

---

## ✅ Verification

After setup, verify everything works:

```bash
# 1. Check email configuration
php artisan vergeflow:check-environment

# 2. Send test email
php artisan vergeflow:test-email your-email@example.com

# 3. Check logs if issues
tail -f storage/logs/laravel.log
```

---

## 🔍 Current Email Status

Run this to see your current email configuration:
```bash
php artisan vergeflow:check-environment
```

Look for the "Mail" section in the output.

---

## 🆘 Common Issues & Fixes

### Issue: "Connection timeout"
**Fix:** 
- Check firewall allows port 587
- Try port 465 with SSL: `MAIL_PORT=465` and `MAIL_ENCRYPTION=ssl`

### Issue: "Authentication failed"
**Fix:**
- Verify API key is correct
- Make sure `MAIL_USERNAME=apikey` (exact string)
- Check API key has "Mail Send" permission

### Issue: "Email not received"
**Fix:**
- Check spam folder
- Verify sender email is verified in SendGrid
- Wait 1-5 minutes (can be delayed)
- Check SendGrid Activity logs

### Issue: "Rate limit exceeded"
**Fix:**
- Free tier: 100 emails/day
- Upgrade plan if needed
- Implement email queuing

---

## 📊 SendGrid Free Tier Limits

- **Daily Limit:** 100 emails/day
- **Monthly Limit:** ~3,000 emails/month
- **Upgrade:** $19.95/month for 40,000 emails

---

## 🎯 Next Steps After Email Setup

1. ✅ Test password reset email
2. ✅ Test order confirmation
3. ✅ Set up email queuing (recommended for production)
4. ✅ Monitor delivery rates
5. ✅ Set up bounce handling

---

## 📞 Need Help?

1. **Check logs:** `storage/logs/laravel.log`
2. **Test command:** `php artisan vergeflow:test-email your@email.com`
3. **SendGrid docs:** https://docs.sendgrid.com
4. **Detailed guide:** See `EMAIL_CONFIGURATION_GUIDE.md`

---

**Ready to set up?** Run:
```bash
php artisan vergeflow:setup-email --interactive
```

Or follow the steps above manually!

