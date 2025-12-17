# System Administrator Features

System Administrators have complete control over the billing system, including:

## 1. User Management

### Create Users
- Access: `/admin/users`
- Create new billing staff, managers, or admin accounts
- Roles available:
  - **Billing Staff**: Create and manage invoices, log payments
  - **Manager**: View department reports and analytics
  - **Administrator**: Full system access

### Edit Users
- Update user names, email addresses, passwords
- Change user roles (billing staff → manager → admin)
- Assign users to departments (required for staff and managers)
- Cannot delete own account (safety feature)

### Delete Users
- Remove users from the system
- Automatic audit trail logging
- Cannot delete own account

## 2. System Configuration

### General Settings
**Access**: `/admin/settings`

Configure core system defaults:
- **Invoice Numbering**
  - Prefix (e.g., "INV")
  - Next invoice number
  - Number format (PREFIX-YYYY-NUMBER, PREFIX-NUMBER, or YYYY-NUMBER)

- **Company Information**
  - Company name
  - Address
  - Phone number
  - Email address

- **Payment Terms**
  - Default payment terms (days)
  - Reminder timing before due date
  - Late payment fee (enabled/disabled)
  - Late payment fee percentage (if enabled)

### Invoice Templates
**Access**: `/admin/settings/templates`

Customize invoice appearance:
- **Header Content**: HTML/text to appear at top of invoices
- **Footer Content**: HTML/text to appear at bottom
- **Tax Settings**
  - Show tax line item (yes/no)
  - Tax rate percentage
- **Discount Settings**
  - Allow discounts (yes/no)
- **Terms & Conditions**: Standard T&C text displayed on invoices

### Payment Settings
**Access**: `/admin/settings/payment`

Configure payment methods and policies:
- **Accepted Payment Methods**
  - Cash
  - Check
  - Bank Transfer
  - Credit/Debit Card
  - Online Payment
  - Other

- **Receipt Configuration**
  - Receipt format (text or PDF)
  - Auto-send receipts via email (yes/no)

- **Payment Restrictions**
  - Minimum payment amount

- **Refund Policy**
  - Policy text displayed to customers

## 3. Record Management

Administrators can delete test or invalid invoices and payments:

### Delete Invoices
- Only administrators can delete invoices
- Soft deletes (can be restored from audit logs if needed)
- Automatic audit trail logging

### Delete Payments
- Only administrators can delete payments
- Used to remove test or erroneous payment records
- Automatic audit trail logging

## 4. Audit Trail Access

View complete system activity log:
- **Access**: `/audit-logs`
- Track all user actions:
  - Invoice creation, updates, deletions
  - Payment logging and modifications
  - User management activities
  - Settings changes

Each audit log entry includes:
- User who performed the action
- Action type (create, update, delete)
- Model affected (Invoice, Payment, User, etc.)
- Timestamp
- Detailed change description

## 5. Dashboard

**Access**: `/dashboard`

View system-wide summary:
- Total invoices (by status)
- Total payments (by status)
- Department breakdown
- Recent activities

## Authorization

All administrator actions are protected by:
- Admin middleware (requires admin role)
- Policy-based authorization
- Automatic audit logging

## Role Hierarchy

```
Admin > Manager > Billing Staff
```

- **Admins** can perform all actions
- **Managers** can view reports and correct billing records (no deletion)
- **Billing Staff** can create/edit/delete invoices and log payments
