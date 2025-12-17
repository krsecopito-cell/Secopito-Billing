# System Administrator Dashboard - Complete Guide

## Overview

The System Administrator Dashboard is a comprehensive control center for managing all aspects of the billing system. Administrators can create and manage user accounts, configure system settings, and delete test or invalid records.

---

## 🎯 Admin Dashboard Features

### 1. **Dashboard Home** (/admin/dashboard)
The main admin dashboard displays:

#### **Quick Action Cards**
- **Manage Users** - Create, edit, delete billing staff and manager accounts
- **Configure System** - Invoice templates, numbering, payment terms
- **Manage Invoices** - Delete test or invalid invoices
- **Manage Payments** - Delete test or invalid payments

#### **System Statistics**
- **User Metrics**
  - Total users
  - Billing staff count
  - Manager count
  - Administrator count

- **Invoice Metrics**
  - Total invoices
  - Pending invoices
  - Overdue invoices
  - Paid invoices

- **Payment Metrics**
  - Total payments
  - Completed payments
  - Failed payments

#### **Information Panels**
- **Departments** - List all departments with user counts
- **Recently Created Users** - Last 5 users added to the system
- **Recent Activities** - Last 10 system activities logged
- **Administration Tools** - Quick links to cleanup and audit logs

---

## 👥 User Management (/admin/users)

### Create Users
1. Go to **Admin → Manage Users**
2. Click **Add New User**
3. Fill in details:
   - Name
   - Email
   - Password
   - Role (Billing Staff, Manager, Admin)
   - Department (required for staff/managers)
4. Click **Create User**

### Edit Users
1. Go to **Admin → Manage Users**
2. Click **Edit** button on user row
3. Update details as needed
4. Change role or department
5. Optionally change password
6. Click **Save Changes**

### Delete Users
1. Go to **Admin → Manage Users**
2. Click **Delete** button on user row
3. Confirm deletion in modal
4. User is removed from system
5. Action logged in audit trail

### User Roles Explained

**Billing Staff**
- Create and edit invoices
- Log and track payments
- View payment history
- Requires department assignment

**Manager**
- View department reports
- See financial analytics
- Correct billing records
- Cannot create/delete invoices
- Requires department assignment

**Administrator**
- Full system access
- Manage all users
- Configure all settings
- Delete any records
- No department required

---

## ⚙️ Configure System (/admin/settings)

### General Settings
Configure invoice numbering, company info, and payment terms:
- Invoice prefix (e.g., "INV")
- Next invoice number
- Invoice number format
- Company name, address, phone, email
- Default payment terms (days)
- Reminder timing before due date
- Late payment fees (optional)

### Invoice Templates (/admin/settings/templates)
Customize invoice appearance:
- Header HTML/text
- Footer HTML/text
- Tax rate and display
- Discount option
- Terms & conditions text

### Payment Settings (/admin/settings/payment)
Configure payment methods and policies:
- Accepted payment methods (Cash, Check, Transfer, Card, Online, Other)
- Receipt format (text or PDF)
- Auto-send receipts via email
- Minimum payment amount
- Refund policy text

---

## 📋 Manage Invoices (/admin/invoices)

### View All Invoices
List all invoices in the system with:
- Invoice number
- Customer name
- Invoice amount
- Status (Pending, Overdue, Paid)
- Due date
- View and delete buttons

### Delete Invalid Invoices
1. Go to **Admin → Manage Invoices**
2. Find invoice to delete
3. Click **Delete** button
4. Review deletion confirmation modal:
   - Invoice number
   - Customer name
   - Amount
   - Warning message
5. Click **Delete Invoice**
6. Associated payments automatically deleted
7. Action logged in audit trail

### Pagination
- Display 20 invoices per page
- Navigate using pagination links
- Search/filter invoices

---

## 💳 Manage Payments (/admin/payments)

### View All Payments
List all payments in the system with:
- Payment ID
- Invoice reference
- Payment amount
- Payment method
- Status (Pending, Completed, Failed)
- Payment date
- View and delete buttons

### Delete Invalid Payments
1. Go to **Admin → Manage Payments**
2. Find payment to delete
3. Click **Delete** button
4. Review deletion confirmation modal:
   - Payment ID
   - Invoice reference
   - Amount
   - Payment method
   - Status
   - Warning message
5. Click **Delete Payment**
6. Invoice status automatically adjusted if needed
7. Action logged in audit trail

### Pagination
- Display 20 payments per page
- Navigate using pagination links

---

## 🧹 Clean Up Test Data (/admin/cleanup)

### Purpose
Remove all test invoices and payments created during development.

### Process
1. Go to **Admin → Clean Up Data**
2. Review statistics:
   - Number of invoices to delete
   - Number of payments to delete
   - User accounts will be preserved
3. Read the warning carefully
4. Check confirmation checkbox
5. Click **Permanently Delete All Billing Data**
6. Confirm action

### What Happens
- ✅ All invoices deleted
- ✅ All payments deleted
- ✅ User accounts preserved
- ✅ System settings preserved
- ✅ Configuration kept intact
- ✅ Audit log of cleanup recorded

### Warning
**This action cannot be undone!** Ensure you have backups before proceeding.

---

## 🔐 Authorization & Security

### Admin-Only Access
All administrator features require:
- Authentication (logged in)
- Admin role (`role === 'admin'`)
- Admin middleware protection

### Audit Trail
All administrative actions are logged:
- Creating users
- Editing users
- Deleting users
- Creating settings
- Updating settings
- Deleting invoices
- Deleting payments
- System cleanup

### Cannot Delete Self
- Admins cannot delete their own account
- Prevents accidental lockout
- Safety feature for system access

---

## 📊 Dashboard Sections

### Statistics Cards
Display KPIs with color-coded borders:
- **Primary (Blue)** - Total counts
- **Success (Green)** - Completed/successful items
- **Warning (Yellow)** - Pending items
- **Danger (Red)** - Issues/overdue items
- **Info (Cyan)** - Informational stats

### Recent Activity
Shows last 10 actions with:
- Action type (Create, Update, Delete)
- Model affected (Invoice, Payment, User)
- User who performed action
- When action occurred (time ago)

### Department List
Shows all departments with:
- Department name
- Number of users assigned
- Link to view users in department

---

## 🎯 Common Admin Tasks

### Task 1: Add New Billing Staff Member
```
1. Admin Dashboard → Manage Users
2. Click "Add New User"
3. Name: Jane Smith
4. Email: jane@company.com
5. Password: (secure password)
6. Role: Billing Staff
7. Department: Sales
8. Click Create User
```

### Task 2: Change User Role from Staff to Manager
```
1. Admin Dashboard → Manage Users
2. Find the user
3. Click Edit
4. Change Role to: Manager
5. Ensure department is set
6. Click Save Changes
```

### Task 3: Delete Test Invoice
```
1. Admin Dashboard → Manage Invoices
2. Find test invoice (INV-2025-001)
3. Click Delete button
4. Review modal details
5. Click Delete Invoice
6. Confirm message appears
```

### Task 4: Configure Invoice Numbering
```
1. Admin Dashboard → Configure System
2. Invoice Prefix: INV
3. Next Invoice Number: 001
4. Format: PREFIX-YYYY-NUMBER
5. Click Save
```

### Task 5: Delete All Test Data Before Production
```
1. Admin Dashboard → Administration Tools
2. Click "Clean Up Test Data"
3. Review statistics
4. Check confirmation
5. Click Delete All Billing Data
6. Confirm final action
```

---

## 📈 Reports & Monitoring

### View System Activity
1. Go to **Admin → Audit Logs** (or Admin Dashboard)
2. See recent activities with:
   - Action performed
   - User who did it
   - When it happened
3. Click on activity for details

### Check User Statistics
Admin Dashboard shows:
- Total number of users
- Breakdown by role
- Recently added users
- Department assignments

### Monitor Invoice/Payment Status
Admin Dashboard displays:
- Total invoices and count by status
- Total payments and count by status
- Quick identification of problems

---

## ✨ Key Features

✅ **Comprehensive Dashboard**
- Overview of all system metrics
- Quick access to all admin functions

✅ **User Management**
- Create, edit, delete user accounts
- Assign roles and departments
- Password management

✅ **System Configuration**
- Invoice templates and numbering
- Company information
- Payment terms and methods

✅ **Record Management**
- Delete test/invalid invoices
- Delete test/invalid payments
- Clean up all test data at once

✅ **Audit Trail**
- Complete logging of all admin actions
- User attribution
- Timestamp tracking

✅ **Security**
- Admin-only access via middleware
- Cannot delete own account
- Confirmation modals for destructive actions

---

## 🚨 Important Notes

### Data Protection
- All deletions are permanent (no undo)
- Always confirm before deleting
- Backups recommended before cleanup

### User Management
- Cannot delete own admin account
- Billings staff/managers require department
- Admins don't require department

### Configuration
- Changes apply system-wide immediately
- Settings are persistent in database
- Some changes affect new invoices only

### Audit Compliance
- All actions logged and timestamped
- Complete change history available
- Non-repudiation of actions

---

## 🔗 Related Documentation

For more information, see:
- [ADMIN_FEATURES.md](ADMIN_FEATURES.md) - Complete admin capabilities
- [COMPLETE_GUIDE.md](COMPLETE_GUIDE.md) - System documentation
- [BILLING_STAFF_FEATURES.md](BILLING_STAFF_FEATURES.md) - Staff features
- [MANAGER_FEATURES.md](MANAGER_FEATURES.md) - Manager features

---

**System Version**: 1.0  
**Last Updated**: December 15, 2025  
**Status**: ✅ Production Ready
