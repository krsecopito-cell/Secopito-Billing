# Getting Started with the Billing & Collection System

## 🚀 Quick Start (5 minutes)

### 1. Start the Development Server

```bash
cd c:\xampp\htdocs\billing
php artisan serve
```

Server will run at: **http://localhost:8000**

### 2. Login with Test Account

Navigate to http://localhost:8000/login and use:

```
Email: admin@example.com
Password: password
```

### 3. Explore the System

- **Admin Dashboard**: See system overview
- **Invoices**: Create and manage invoices
- **Payments**: Log and track payments
- **Admin Settings**: Configure system defaults
- **Users**: Manage user accounts

---

## 👥 User Roles & Access

### 🔐 Billing Staff (cashier@example.com)
Can:
- ✅ Create invoices
- ✅ Edit/delete pending invoices
- ✅ Log payments
- ✅ View payment history
- ✅ Mark invoices overdue

Cannot:
- ❌ Delete paid invoices
- ❌ View reports
- ❌ Manage users
- ❌ Change settings

### 📊 Manager (manager@example.com)
Can:
- ✅ View department reports
- ✅ See financial analytics
- ✅ Update invoice amounts
- ✅ View 12-month trends
- ✅ Track overdue invoices

Cannot:
- ❌ Create/delete invoices
- ❌ Log payments directly
- ❌ Manage users
- ❌ Change settings

### ⚙️ Administrator (admin@example.com)
Can:
- ✅ Do everything
- ✅ Manage users
- ✅ Configure system
- ✅ Customize templates
- ✅ Delete records
- ✅ View audit logs

---

## 📋 Common Tasks

### Create an Invoice

1. Login as **Billing Staff** or **Admin**
2. Click **Invoices** → **Create Invoice**
3. Fill in:
   - Customer (select from dropdown)
   - Amount
   - Due date
4. Click **Create Invoice**
5. Invoice gets auto-numbered (e.g., INV-2024-001)

### Log a Payment

1. Click **Payments** → **Log Payment**
2. Select the invoice
3. Enter:
   - Amount
   - Payment method (Cash, Check, Card, etc.)
   - Reference number (optional)
4. Click **Record Payment**
5. If fully paid, invoice status changes to "Paid"

### View Department Report

1. Login as **Manager** or **Admin**
2. Click **Reports** → **Summary**
3. View:
   - Total invoices/payments
   - Status breakdown
   - Payment methods
   - 12-month trends
   - Overdue invoices

### Configure System Settings

1. Login as **Admin**
2. Click **Settings** in sidebar
3. Configure:
   - Company information
   - Invoice numbering
   - Payment terms
   - Templates
   - Payment methods

### Manage Users

1. Login as **Admin**
2. Click **Settings** → navigate to Users section
3. Create new user:
   - Fill name, email, password
   - Select role (Staff, Manager, Admin)
   - Assign department
   - Click **Create User**

---

## 🗄️ Database Setup

If you need to reset the database:

```bash
# Reset and re-seed
php artisan migrate:refresh --seed

# Seed only (if tables exist)
php artisan db:seed
```

This will create all test accounts with demo data.

---

## 📍 Key Routes

| Page | URL | Users |
|------|-----|-------|
| Login | `/login` | All |
| Dashboard | `/dashboard` | All |
| Invoices | `/invoices` | Staff, Manager, Admin |
| Payments | `/payments` | Staff, Manager, Admin |
| Reports | `/reports/summary` | Manager, Admin |
| Settings | `/admin/settings` | Admin only |
| Users | `/admin/users` | Admin only |
| Audit Logs | `/audit-logs` | All |

---

## 🔒 Important Security Notes

- Passwords are hashed (bcrypt)
- All forms protected with CSRF tokens
- Role-based access control enforced
- Admin account cannot delete itself
- All actions are logged in audit trail

---

## 📱 Browser Compatibility

Works on:
- ✅ Chrome/Chromium (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Edge (latest)
- ✅ Mobile browsers (responsive design)

---

## 🆘 Troubleshooting

### Page shows error
- Clear browser cache: `Ctrl+Shift+Delete`
- Clear Laravel cache: `php artisan cache:clear`

### Can't login
- Check email is correct (case-sensitive)
- Password is "password"
- Database is seeded: `php artisan db:seed`

### Settings not saving
- You must be admin role
- Check database connection
- Check file permissions on storage/ folder

### Invoice numbering seems off
- Reset next number in `/admin/settings`
- Check current `invoice_next_number` value

### Migration errors when starting fresh
- Delete the database
- Re-run: `php artisan migrate --fresh --seed`

---

## 📚 Full Documentation

For detailed guides, see:
- **[COMPLETE_GUIDE.md](COMPLETE_GUIDE.md)** - Comprehensive system documentation
- **[QUICK_START.md](QUICK_START.md)** - Quick reference
- **[BILLING_STAFF_FEATURES.md](BILLING_STAFF_FEATURES.md)** - Staff capabilities
- **[MANAGER_FEATURES.md](MANAGER_FEATURES.md)** - Manager capabilities
- **[ADMIN_FEATURES.md](ADMIN_FEATURES.md)** - Admin capabilities

---

## 🎯 Next Steps

1. **Explore the dashboard** - Get familiar with the interface
2. **Create test invoices** - Try the invoice creation flow
3. **Log test payments** - See how payments update invoice status
4. **Check reports** - Login as manager to see analytics
5. **Configure settings** - Login as admin to customize

---

## 📞 Support

If you encounter issues:

1. Check the relevant feature documentation
2. Review the SYSTEM_STATUS.md for implementation details
3. Check app logs: `storage/logs/laravel.log`
4. Verify database setup: `php artisan tinker` then `DB::statement('SELECT 1')`

---

## 🎓 Key Concepts

### Invoice Status Flow
```
Created (Pending) → Overdue (past due date) → Paid (payment logged)
```

### Payment Tracking
```
Log Payment → Check Amount → Update Invoice Status → Log in Audit Trail
```

### User Roles
```
Admin > Manager > Billing Staff
(Admin can do everything)
(Manager can only view and update)
(Staff can create and manage)
```

---

**System Version**: 1.0  
**Last Updated**: December 15, 2024  
**Status**: ✅ Production Ready
