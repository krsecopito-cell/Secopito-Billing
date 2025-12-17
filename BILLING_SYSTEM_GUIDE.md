# Billing & Collection System

A comprehensive Laravel-based billing and collection management system with role-based access control.

## Features

### For Billing Staff / Cashiers
- ✅ Create new invoices with customer, period, amount, and due date
- ✅ View all issued invoices
- ✅ Update invoice details before payment recording
- ✅ Delete unpaid invoices created in error
- ✅ Log payments with methods (cash, check, transfer, card, online)
- ✅ Mark invoices as overdue
- ✅ Track payment status (paid, partially paid, unpaid)

### For Managers / Supervisors
- ✅ View invoices and payments for their department
- ✅ Generate summary reports
- ✅ Track total billed amounts and payments received
- ✅ Monitor overdue invoices
- ✅ Update records for error correction

### For System Administrators
- ✅ Create and manage user accounts with roles
- ✅ Configure system settings
- ✅ Access full audit trails
- ✅ Delete test or invalid records
- ✅ View comprehensive reports

### System-Level Features
- ✅ Automatic audit logging of all actions
- ✅ Invoice numbering (auto-generated: INV-YYYY-XXXXXX)
- ✅ Payment history preservation
- ✅ Overdue tracking and management
- ✅ Department-based access control
- ✅ Bootstrap 5 responsive UI
- ✅ Real-time payment status updates

## Installation

### 1. Clone or Download
```bash
cd c:\xampp\htdocs\billing
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Setup
```bash
cp .env.example .env
```

Edit `.env` file with your database configuration:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=billing
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Create Database
```bash
# Create the database in MySQL
# Then run migrations

php artisan migrate
```

### 6. Seed Test Data
```bash
php artisan db:seed
```

This creates:
- **Admin Account**: admin@billing.com / password
- **Manager Account**: manager@billing.com / password
- **Billing Staff Account**: billing@billing.com / password
- **Cashier Account**: cashier@billing.com / password
- Sample departments, customers, invoices, and payments

### 7. Start Development Server
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## Database Schema

### Users Table
- `id`, `name`, `email`, `password`
- `role` (enum: admin, manager, billing_staff, cashier)
- `department_id` (foreign key)

### Invoices Table
- `id`, `invoice_number` (unique)
- `customer_id`, `billing_period`, `amount`
- `due_date`, `status` (enum: unpaid, partially_paid, paid, overdue, cancelled)
- `created_by` (user who created), `issued_at`
- `notes`, timestamps

### Payments Table
- `id`, `invoice_id`
- `amount`, `payment_method` (cash, check, transfer, card, online, other)
- `payment_date`, `reference_number`
- `status` (enum: pending, completed, failed, cancelled)
- `recorded_by` (user who recorded), `notes`
- timestamps

### AuditLogs Table
- `id`, `user_id`, `action`, `entity_type`, `entity_id`
- `old_values`, `new_values` (JSON)
- `ip_address`, `user_agent`
- timestamps

### Customers Table
- `id`, `name`, `email`, `phone`
- `department_id`, `address`
- timestamps

### Departments Table
- `id`, `name`, `description`
- timestamps

## User Roles & Permissions

### Admin
- Full system access
- Create/edit/delete all invoices and payments
- View all departments and users
- Access audit logs
- Generate reports

### Manager
- View invoices/payments for their department
- Update records for error correction
- Generate department reports
- Cannot delete invoices
- Limited user management

### Billing Staff
- Create and manage invoices
- View invoices in their department
- Update unpaid invoices (before payment)
- Delete invoices without payments
- Log payments
- Cannot modify other staff's records

### Cashier
- View invoices and payments
- Log new payments
- Modify pending payments
- Cannot create invoices

## Routes

### Dashboard
- `GET /` - Dashboard
- `GET /dashboard` - Dashboard

### Invoices
- `GET /invoices` - List invoices
- `GET /invoices/create` - Create invoice form
- `POST /invoices` - Store new invoice
- `GET /invoices/{invoice}` - View invoice details
- `GET /invoices/{invoice}/edit` - Edit invoice form
- `PUT /invoices/{invoice}` - Update invoice
- `DELETE /invoices/{invoice}` - Delete invoice
- `POST /invoices/{invoice}/mark-overdue` - Mark as overdue

### Payments
- `GET /payments` - List payments
- `GET /payments/create` - Create payment form
- `POST /payments` - Store new payment
- `GET /payments/{payment}` - View payment details
- `GET /payments/{payment}/edit` - Edit payment form
- `PUT /payments/{payment}` - Update payment
- `DELETE /payments/{payment}` - Delete payment
- `POST /payments/{payment}/mark-completed` - Mark completed
- `POST /payments/{payment}/mark-failed` - Mark failed

### Reports
- `GET /reports/summary` - Summary report

## Features in Detail

### Invoice Management
- Automatic invoice numbering
- Link to customers and billing periods
- Track due dates and mark overdue
- Cannot update after payment is recorded
- Cannot delete overdue invoices
- View payment history per invoice
- Calculate remaining balance

### Payment Tracking
- Log payments with multiple methods
- Track payment status (pending, completed, failed)
- Link payments to specific invoices
- Prevent payment amount exceeding remaining balance
- Auto-update invoice status based on payments
- Edit pending payments before marking complete

### Audit Logging
- Track all create, update, delete actions
- Record IP address and user agent
- Store old and new values for updates
- Link to user who made the change
- Timestamp all actions

### Access Control
- Role-based authorization using Laravel policies
- Department-based filtering
- Prevent unauthorized access
- Restrict operations based on invoice/payment status

## Validation

### Invoice Creation
- Customer must exist
- Amount must be > 0
- Due date must be in future
- Billing period is required

### Payment Recording
- Invoice must exist
- Amount must be > 0 and ≤ remaining balance
- Payment date must be ≤ today
- Payment method is required

## Error Handling
- Validation error messages displayed in UI
- Transaction rollback on errors
- User-friendly error notifications
- Prevent double-submission with redirects

## UI Components

### Bootstrap 5 Design
- Responsive navbar with role-based menus
- Card-based layout
- Data tables with pagination
- Forms with proper validation
- Status badges and progress bars
- Alert notifications
- Modal confirmations for deletions

## File Structure

```
app/
  ├── Http/Controllers/
  │   ├── DashboardController.php
  │   ├── InvoiceController.php
  │   ├── PaymentController.php
  ├── Models/
  │   ├── Invoice.php
  │   ├── Payment.php
  │   ├── AuditLog.php
  │   ├── User.php
  │   ├── Customer.php
  │   └── Department.php
  ├── Policies/
  │   ├── InvoicePolicy.php
  │   └── PaymentPolicy.php
resources/views/
  ├── layouts/app.blade.php
  ├── dashboard.blade.php
  ├── auth/login.blade.php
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
  └── reports/summary.blade.php
database/migrations/
  ├── ..._create_invoices_table.php
  ├── ..._create_payments_table.php
  ├── ..._create_audit_logs_table.php
  └── ..._add_role_and_department_to_users.php
```

## Business Logic

### Invoice Status Flow
```
Created as "Unpaid"
  ↓
Can mark as "Overdue" if past due date
  ↓
Becomes "Partially Paid" when partial payment received
  ↓
Becomes "Paid" when full amount paid
```

### Payment Status Flow
```
Created as "Pending"
  ↓
Can mark as "Completed" (affects invoice status)
  ↓
Or mark as "Failed" (reverts to pending for retry)
```

### Deletion Rules
- **Invoices**: Can only delete if no payments and not overdue
- **Payments**: Can only delete if pending status
- **Users**: Cannot delete (archive instead in real system)

## Performance Optimization

- Indexed foreign keys
- Indexed status columns
- Indexed date columns for filtering
- Eager loading of relationships
- Pagination for large result sets

## Security Features

- CSRF protection on all forms
- Authorization checks on all operations
- Input validation on all requests
- SQL injection prevention (Laravel ORM)
- XSS prevention (Blade escaping)
- Password hashing (bcrypt)
- Audit trails for accountability

## Future Enhancements

- Email notifications for overdue invoices
- Payment reminders
- Invoice templates customization
- Recurring invoices
- Payment plans
- Multi-currency support
- API endpoints for integrations
- Advanced reporting and analytics
- Invoice export to PDF
- Automated payment retries

## Support

For issues or questions, please refer to Laravel documentation:
- https://laravel.com/docs
- https://laravel.com/docs/authorization

## License

This project is open source and available for educational and commercial use.

---

**Last Updated**: December 15, 2025
**Version**: 1.0.0
