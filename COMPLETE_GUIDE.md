# Billing & Collection System - Complete Implementation Guide

## System Overview

A comprehensive Laravel-based billing and collection system with role-based access control, invoice management, payment tracking, and administrative controls.

## Technology Stack

- **Framework**: Laravel 11
- **Database**: MySQL/MariaDB
- **Frontend**: Bootstrap 5 with HTML/PHP Blade templating
- **Authentication**: Laravel's built-in authentication system
- **Authorization**: Gate & Policy-based system
- **ORM**: Eloquent
- **Testing**: PEST Framework

## Database Schema

### Core Tables

1. **users** - System users with roles (billing_staff, manager, admin)
   - Columns: id, name, email, password, role, department_id, timestamps

2. **departments** - Business departments
   - Columns: id, name, description, created_at, updated_at

3. **customers** - Invoice recipients
   - Columns: id, name, email, phone, address, city, state, zip, country, timestamps

4. **invoices** - Billing documents
   - Columns: id, invoice_number, customer_id, department_id, amount, status, due_date, created_at, updated_at
   - Status: pending, overdue, paid

5. **payments** - Payment records
   - Columns: id, invoice_id, amount, payment_method, status, reference_number, created_at, updated_at
   - Status: pending, completed, failed

6. **audit_logs** - Activity tracking
   - Columns: id, user_id, action, model, model_id, details, created_at

7. **settings** - System configuration (key-value)
   - Columns: key (primary), value, created_at, updated_at

## User Roles & Permissions

### 1. Billing Staff
**Login**: email@example.com / password

**Capabilities**:
- ✅ Create new invoices
- ✅ Edit own invoices (if pending)
- ✅ Delete own invoices (if pending)
- ✅ Log payments against invoices
- ✅ View payment history
- ✅ Mark invoices as overdue
- ✅ View dashboard summary
- ❌ Cannot delete paid invoices
- ❌ Cannot delete payments
- ❌ Cannot view department reports
- ❌ Cannot manage users

**Key Views**:
- `/dashboard` - Overview of invoices by status
- `/invoices` - List all invoices (CRUD operations)
- `/payments` - List payments, log new payments

### 2. Managers
**Login**: manager@example.com / password

**Capabilities**:
- ✅ View department reports and analytics
- ✅ View 12-month financial trends
- ✅ See overdue invoice tracking
- ✅ Correct billing records (update invoice amounts)
- ✅ View audit logs for accountability
- ✅ View dashboard
- ❌ Cannot delete records
- ❌ Cannot create/edit invoices
- ❌ Cannot log payments directly
- ❌ Cannot manage users

**Key Views**:
- `/dashboard` - Department overview
- `/reports/summary` - Comprehensive department analytics

### 3. System Administrators
**Login**: admin@example.com / password

**Capabilities**:
- ✅ Manage user accounts (create, edit, delete)
- ✅ Configure system settings
- ✅ Customize invoice templates
- ✅ Set payment terms and methods
- ✅ Delete test/invalid records
- ✅ View complete audit trail
- ✅ All billing staff capabilities
- ✅ All manager capabilities

**Key Views**:
- `/dashboard` - System overview
- `/admin/users` - User management
- `/admin/settings` - General configuration
- `/admin/settings/templates` - Invoice templates
- `/admin/settings/payment` - Payment configuration
- `/audit-logs` - Complete activity log

## Features Overview

### Invoice Management
- **Create**: Generate new invoices with invoice numbering
- **Edit**: Update invoice details while pending
- **Status Tracking**: Pending, Overdue, Paid
- **Auto-numbering**: Configurable prefix and format
- **Custom Templates**: Header, footer, T&C customization

### Payment Processing
- **Multiple Methods**: Cash, Check, Bank Transfer, Card, Online, Other
- **Status Tracking**: Pending, Completed, Failed
- **Receipt Generation**: Text or PDF format
- **Auto-send Receipts**: Optional email receipt delivery
- **Amount Tracking**: Individual payment records with reference numbers

### Department Analytics
- **Financial Summary**: Total invoices and payments by status
- **Status Breakdown**: Pie charts of invoice distribution
- **Payment Methods**: Distribution of payment methods used
- **12-Month Trends**: Historical invoice and payment data
- **Overdue Tracking**: List of overdue invoices with details

### Audit Trail
- **Complete History**: Every action logged (create, update, delete)
- **User Attribution**: Who performed each action
- **Timestamps**: Exact time of each action
- **Change Details**: What was changed and how
- **Model Tracking**: Which invoice/payment was affected

### System Configuration
- **Invoice Numbering**: Customize invoice number format
- **Company Info**: Set default company details
- **Payment Terms**: Configure default payment deadlines
- **Late Fees**: Optional late payment penalties
- **Reminders**: Pre-due-date notification timing
- **Templates**: Customize invoice appearance
- **Payment Methods**: Select accepted payment methods
- **Receipts**: Configure receipt format and delivery

## Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- MySQL 8.0+
- Laravel CLI (optional but recommended)

### Quick Start

1. **Clone/Navigate to Project**
   ```bash
   cd c:\xampp\htdocs\billing
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Update `.env` with your database credentials:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=billing
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Run Migrations**
   ```bash
   php artisan migrate
   ```

   This creates all tables and seeds initial test data

5. **Start Development Server**
   ```bash
   php artisan serve
   ```

   Access at: http://localhost:8000

6. **Access Admin Panel**
   ```
   URL: http://localhost:8000/login
   Admin Email: admin@example.com
   Password: password
   ```

### Test Accounts

After running migrations, these accounts are available:

| Email | Password | Role | Department |
|-------|----------|------|-----------|
| admin@example.com | password | Admin | N/A |
| manager@example.com | password | Manager | Sales |
| billing@example.com | password | Billing Staff | Sales |
| cashier@example.com | password | Billing Staff | Accounting |

## API Endpoints

### Authentication
- `GET /login` - Login form
- `POST /login` - Submit login
- `POST /logout` - Logout

### Dashboard
- `GET /dashboard` - Main dashboard

### Invoices
- `GET /invoices` - List invoices
- `GET /invoices/create` - Create form
- `POST /invoices` - Store new invoice
- `GET /invoices/{id}` - View invoice
- `GET /invoices/{id}/edit` - Edit form
- `PUT /invoices/{id}` - Update invoice
- `DELETE /invoices/{id}` - Delete invoice
- `POST /invoices/{id}/mark-overdue` - Mark as overdue

### Payments
- `GET /payments` - List payments
- `GET /payments/create` - Log payment form
- `POST /payments` - Store payment
- `GET /payments/{id}` - View payment
- `GET /payments/{id}/edit` - Edit form
- `PUT /payments/{id}` - Update payment
- `DELETE /payments/{id}` - Delete payment
- `POST /payments/{id}/mark-completed` - Mark as completed
- `POST /payments/{id}/mark-failed` - Mark as failed

### Reports
- `GET /reports/summary` - Manager report

### User Management (Admin only)
- `GET /admin/users` - List users
- `GET /admin/users/create` - Create form
- `POST /admin/users` - Store user
- `GET /admin/users/{id}/edit` - Edit form
- `PUT /admin/users/{id}` - Update user
- `DELETE /admin/users/{id}` - Delete user

### Settings (Admin only)
- `GET /admin/settings` - General settings form
- `PUT /admin/settings` - Update settings
- `GET /admin/settings/templates` - Template form
- `PUT /admin/settings/templates` - Update templates
- `GET /admin/settings/payment` - Payment settings form
- `PUT /admin/settings/payment` - Update payment settings

### Audit Logs
- `GET /audit-logs` - View activity log
- `GET /audit-logs/{id}` - View specific log entry

## Code Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── InvoiceController.php
│   │   ├── PaymentController.php
│   │   ├── DashboardController.php
│   │   ├── ReportController.php
│   │   ├── AdminSettingsController.php
│   │   ├── UserController.php
│   │   └── AuditLogController.php
│   ├── Middleware/
│   │   └── AdminMiddleware.php
│
├── Models/
│   ├── User.php
│   ├── Invoice.php
│   ├── Payment.php
│   ├── Department.php
│   ├── Customer.php
│   ├── AuditLog.php
│   └── Setting.php
│
├── Policies/
│   ├── InvoicePolicy.php
│   ├── PaymentPolicy.php
│   ├── UserPolicy.php
│   └── SettingPolicy.php
│
└── Providers/
    └── AppServiceProvider.php

database/
├── migrations/
│   └── [All table migrations]
│
└── seeders/
    └── DatabaseSeeder.php

resources/
└── views/
    ├── layouts/
    │   └── app.blade.php
    ├── auth/
    │   └── login.blade.php
    ├── dashboard.blade.php
    ├── invoices/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   ├── edit.blade.php
    │   └── show.blade.php
    ├── payments/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   ├── edit.blade.php
    │   └── show.blade.php
    ├── admin/
    │   └── settings/
    │       ├── index.blade.php
    │       ├── templates.blade.php
    │       └── payment.blade.php
    ├── users/
    │   ├── index.blade.php
    │   ├── create.blade.php
    │   └── edit.blade.php
    └── audit-logs/
        └── index.blade.php

routes/
└── web.php
```

## Authorization System

### Policy-Based Access Control

Each model has a dedicated policy class:

1. **InvoicePolicy**
   - Billing staff can create/edit/delete own invoices
   - Managers can view and update invoices
   - Admins can perform all actions

2. **PaymentPolicy**
   - Billing staff can log and edit payments
   - Managers can view payments
   - Admins can perform all actions

3. **UserPolicy**
   - Only admins can manage users
   - Cannot delete own account

4. **SettingPolicy**
   - Only admins can edit settings

### Middleware Protection

- **auth** - Requires authenticated user
- **admin** - Requires admin role

## Security Features

- ✅ CSRF protection on all forms
- ✅ Password hashing (bcrypt)
- ✅ Role-based access control
- ✅ Policy-based authorization
- ✅ Audit trail for all actions
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ XSS prevention (Blade templating)

## Database Relations

```
User
├── invoices (1:many)
├── payments (1:many) [via audit logs]
├── audit_logs (1:many)
└── department (many:1)

Department
├── users (1:many)
└── invoices (1:many)

Customer
└── invoices (1:many)

Invoice
├── customer (many:1)
├── department (many:1)
├── payments (1:many)
└── audit_logs (1:many)

Payment
├── invoice (many:1)
└── audit_logs (1:many)

Setting
└── Key-value configuration

AuditLog
└── user (many:1)
```

## Common Tasks

### Create a New Invoice
1. Login as Billing Staff
2. Navigate to "Invoices" → "Create"
3. Fill invoice details
4. Click "Create Invoice"
5. Invoice assigned auto-number

### Log a Payment
1. Navigate to "Payments" → "Log Payment"
2. Select invoice
3. Enter payment amount and method
4. Click "Record Payment"
5. Invoice status updated if fully paid

### View Department Report
1. Login as Manager
2. Click "Reports"
3. View financial summary and trends
4. Export data if needed

### Configure System
1. Login as Administrator
2. Navigate to "/admin/settings"
3. Update company info, invoice format, etc.
4. Save changes
5. Changes apply system-wide

### Manage Users
1. Login as Administrator
2. Navigate to "/admin/users"
3. Create, edit, or delete users
4. Assign to departments
5. Changes logged in audit trail

## Troubleshooting

### Migration Errors
```bash
# Reset database and re-run migrations
php artisan migrate:refresh --seed
```

### Permission Denied Errors
- Check user role in database: `SELECT role FROM users WHERE email='...';`
- Verify policy is checking correct role value

### Settings Not Saving
- Ensure user is admin: `$user->role === 'admin'`
- Check that Setting model exists in database

### Invoice Number Conflicts
- Reset next number in `/admin/settings`
- Check invoice_next_number setting value

## Performance Optimization

- Invoices and payments use indexes on foreign keys
- Department and customer queries use `with()` eager loading
- Pagination (15 items per page) on large lists
- Audit log queries optimized with timestamps

## Future Enhancements

Potential additions:
- Email notifications for overdue invoices
- PDF invoice generation
- Payment gateway integration
- Bulk invoice operations
- Advanced reporting (charts, graphs)
- Mobile application
- API for third-party integrations
- Multi-company support
- Tax calculations
- Recurring invoices

## Support & Documentation

For detailed feature documentation, see:
- [BILLING_STAFF_FEATURES.md](BILLING_STAFF_FEATURES.md) - Billing staff capabilities
- [MANAGER_FEATURES.md](MANAGER_FEATURES.md) - Manager/supervisor capabilities
- [ADMIN_FEATURES.md](ADMIN_FEATURES.md) - Administrator capabilities
- [QUICK_START.md](QUICK_START.md) - Quick reference guide

## License

This system is provided as-is for educational and business use.
