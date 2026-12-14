# Access Control Separation - TrackMate Style

## Overview
This document describes the separation of access control between Super Admin and Company Admin users, following TrackMate Lite's architecture.

## User Roles & Access

### 1. Super Admin (`role = 'super_admin'`)
- **Access:** **EVERYTHING** - Can access:
  - `/super-admin/*` routes (Super Admin panel)
  - `/admin/*` routes (Company Admin panel)
  - Public website routes (customer-facing)
- **Client ID:** `NULL` (system-level, no company assignment)
- **Purpose:** Control the entire software system
- **Login:** Can login via `/super-admin/login` OR `/admin/login`
- **Database:** Stored in `vergeflow_main` database, can access any company database

### 2. Company Admin (`role = 'admin'` + `client_id` is set)
- **Access:** `/admin/*` routes only
- **Client ID:** Must be assigned to a company (required)
- **Purpose:** Manage their specific company/client
- **Login:** `/admin/login`
- **Database:** Stored in `vergeflow_main` for authentication, but works with their company database (`vergeflow_company_{id}`)
- **Cannot access:** `/super-admin/*` routes (redirected to admin dashboard)

### 3. Regular User (`role = 'user'`)
- **Access:** Public routes and customer dashboard
- **Client ID:** Optional (can be assigned to a company)
- **Purpose:** Shopping and customer activities
- **Login:** Standard login

## Key Changes Made

### 1. User Model (`app/Models/User.php`)
- Added `isCompanyAdmin()` method: Checks for `role === 'admin'` AND `client_id !== null`
- `isAdmin()` still returns true for both admin and super_admin (backward compatibility)
- `isSuperAdmin()` returns true only for super_admin
- `isClientAdmin()` returns true for admin with client_id

### 2. Admin Middleware (`app/Http/Middleware/AdminMiddleware.php`)
- **Allows super_admin users** to access admin panel (they can access everything)
- **Allows company admin** (`isCompanyAdmin()`) to access admin routes
- Super admins pass through without restrictions

### 3. Admin Login Controller (`app/Http/Controllers/Auth/AdminLoginController.php`)
- **Allows super_admin users** to login via `/admin/login` (they can access everything)
- **Allows company admin** (`isCompanyAdmin()`) to login via `/admin/login`
- Super admins can use either login portal

### 4. Super Admin Controller (`app/Http/Controllers/SuperAdminController.php`)
- **Enforces rules when creating users:**
  - Super Admin: `client_id` must be `NULL` (system-level)
  - Admin: `client_id` is **REQUIRED** (company-level)
  - Regular User: `client_id` is optional
- All users stored in `main` database for authentication

### 5. User Creation Form (`resources/views/super_admin/users/create.blade.php`)
- **Dynamic client selection:**
  - Admin role: Client selection is **required** (shows red asterisk)
  - Super Admin role: Client selection is **hidden** (no client_id)
  - Regular User: Client selection is optional
- JavaScript enforces these rules dynamically

## Access Flow

### Super Admin Login Flow
```
1. User visits /super-admin/login
2. SuperAdminLoginController checks:
   - If already logged in as super_admin → redirect to super admin dashboard
   - If logged in as admin → show error, redirect to admin dashboard
3. On successful login:
   - Only super_admin users allowed
   - Redirects to /super-admin/dashboard
4. SuperAdminMiddleware protects all /super-admin/* routes
```

### Company Admin Login Flow
```
1. User visits /admin/login
2. AdminLoginController checks:
   - If already logged in as company_admin → redirect to admin dashboard
   - If already logged in as super_admin → redirect to admin dashboard (super admin can access)
3. On successful login:
   - Super_admin users allowed (can access everything)
   - Company_admin users allowed (admin role + client_id)
   - Redirects to /admin/dashboard
4. AdminMiddleware protects all /admin/* routes
   - Allows super_admin users (full access)
   - Allows company_admin (admin + client_id)
```

## Database Structure

### Main Database (`vergeflow_main`)
- Stores all user records for authentication
- Super Admin users: `role = 'super_admin'`, `client_id = NULL`
- Company Admin users: `role = 'admin'`, `client_id = {company_id}`
- Regular users: `role = 'user'`, `client_id = {company_id}` (optional)

### Company Databases (`vergeflow_company_{id}`)
- Each company has its own database
- Company admins work with their company's database
- Contains company-specific data (products, orders, customers, etc.)

## Security Features

1. **Super Admin Full Access:** Super admins can access everything (super-admin panel, admin panel, and website)
2. **Company Isolation:** Company admins can only access their assigned company
3. **Middleware Protection:** Both panels protected by dedicated middleware
4. **Login Validation:** Login controllers enforce role-based access
5. **User Creation Rules:** Super admin enforces proper user creation rules

## Testing Checklist

- [ ] Super admin can login via `/super-admin/login`
- [ ] Super admin can login via `/admin/login` (full access)
- [ ] Super admin can access `/super-admin/*` routes
- [ ] Super admin can access `/admin/*` routes (full access)
- [ ] Super admin can access public website routes
- [ ] Company admin can login via `/admin/login`
- [ ] Company admin cannot login via `/super-admin/login`
- [ ] Company admin accessing `/super-admin/*` routes is redirected
- [ ] Creating super admin user requires `client_id = NULL`
- [ ] Creating admin user requires `client_id` to be set
- [ ] Super admin can create users in super admin panel
- [ ] Company admin can only see/manage their company data

## Migration Notes

If you have existing users:
1. **Super Admin users:** Ensure `client_id = NULL`
2. **Admin users:** Ensure `client_id` is set to their company
3. Run: `php artisan tinker` to check/fix existing users:
   ```php
   // Check super admins
   User::on('main')->where('role', 'super_admin')->whereNotNull('client_id')->get();
   
   // Check admins without client_id
   User::on('main')->where('role', 'admin')->whereNull('client_id')->get();
   ```

## Summary

This implementation ensures:
- ✅ Super Admin can access **EVERYTHING** (super-admin panel, admin panel, and website)
- ✅ Super Admin panel is **exclusively** for super_admin users (system-level)
- ✅ Admin panel is accessible by **both** super_admin and company admin users
- ✅ Company admins can only access admin panel and website (their company)
- ✅ Clear separation of concerns (TrackMate-style)
- ✅ Proper access control and security
- ✅ User creation enforces correct role/client_id relationships

