# Manager / Supervisor Features

## Overview
Managers and Supervisors have access to department-wide reports and can correct billing records. Their primary responsibilities are oversight, reporting, and error correction.

---

## Manager Features

### 1. View All Department Invoices ✅
**Requirement:** Can view all invoices and payment records for their department or team.

**Implementation:**
- **Route:** `GET /invoices` → Department invoices list (filtered automatically)
- **Authorization:** `InvoicePolicy@viewAny()` - Managers can view their department's invoices
- **Automatic Filtering:** All queries automatically filtered to show only the manager's department
- **Display Features:**
  - Invoice number with unique identifier
  - Customer name
  - Billing period
  - Invoice amount
  - Due date with overdue indicator
  - Invoice status with color-coded badges
  - Paid amount to date
- **Filtering Options:**
  - By Status (Unpaid, Partially Paid, Paid, Overdue)
  - By Customer name (search)
  - By Date Range (from/to)
- **Pagination:** 15 invoices per page
- **Action Buttons:** View, Edit (for corrections)

**View:** `resources/views/invoices/index.blade.php`

---

### 2. View All Department Payments ✅
**Requirement:** Can view all invoices and payment records for their department or team.

**Implementation:**
- **Route:** `GET /payments` → Department payments list (filtered automatically)
- **Authorization:** `PaymentPolicy@viewAny()` - Managers can view their department's payments
- **Automatic Filtering:** All queries automatically filtered to show only the manager's department
- **Display Features:**
  - Invoice number (clickable link)
  - Customer name
  - Payment amount
  - Payment date
  - Payment method (Cash, Check, Transfer, Card, Online, Other)
  - Reference number
  - Payment status (Pending, Completed, Failed)
  - User who recorded the payment
- **Filtering Options:**
  - By Status (Pending, Completed, Failed)
  - By Payment Method
  - By Date Range (from/to)
- **Pagination:** 15 payments per page
- **Action Buttons:** View, Edit (pending only)

**View:** `resources/views/payments/index.blade.php`

---

### 3. Generate Department Summary Reports ✅
**Requirement:** Can generate summary reports showing total billed amounts, payments received, and overdue invoices.

**Implementation:**
- **Route:** `GET /reports/summary` → Manager report dashboard
- **Authorization:** Only managers and admins can access
- **Department Filtering:** Automatically filtered to manager's department
- **Report Contents:**

#### Key Metrics (Top Row)
- **Total Billed:** Sum of all invoice amounts
  - Shows number of invoices
- **Total Paid:** Sum of completed payments
  - Shows collection percentage
- **Pending Payment:** Total outstanding amount
  - Shows percentage of outstanding
- **Overdue Amount:** Sum of overdue invoice balances
  - Shows count of overdue invoices

#### Invoice Status Breakdown
- **Paid Invoices:** Count and percentage
- **Partially Paid Invoices:** Count and percentage
- **Unpaid Invoices:** Count and percentage
- **Overdue Invoices:** Count and percentage

#### Payment Method Distribution
- Breakdown of payments by method:
  - Count of payments per method
  - Total amount received per method
- Visual table showing:
  - Payment method
  - Number of transactions
  - Total amount collected

#### Overdue Invoices Table
Shows detailed information about all overdue invoices:
- Invoice number (clickable)
- Customer name
- Original invoice amount
- Due date
- Days overdue (red badge)
- Remaining balance
- Quick action button to view/manage

#### 12-Month Billing Trend
Historical analysis showing:
- For each of the last 12 months:
  - Month/Year label
  - Total amount billed
  - Total amount paid
  - Collection rate with progress bar
    - Green: ≥80% collection rate
    - Yellow: 50-79% collection rate
    - Red: <50% collection rate

#### Recent Invoices (Last 10)
Quick view table showing:
- Invoice number (clickable)
- Customer name
- Amount
- Current status (with color badge)

#### Recent Payments (Last 10)
Quick view table showing:
- Invoice number (clickable)
- Payment amount
- Payment method (badge)
- Payment status (Pending/Completed/Failed)

**View:** `resources/views/reports/manager.blade.php`

---

### 4. Update Invoice Records (Corrections) ✅
**Requirement:** Can update invoice or payment records to correct errors before finalization.

**Implementation:**
- **Route:** `GET /invoices/{invoice}/edit` → Edit form
- **Route:** `PUT /invoices/{invoice}` → Update invoice
- **Authorization:** `InvoicePolicy@update()`
  - Managers can edit invoices in their department
  - Used for corrections before finalization
  - NOT restricted to unpaid invoices (unlike billing staff)
- **Editable Fields:**
  - Billing Period (to correct month/period)
  - Amount (to adjust invoice total)
  - Due Date (to modify due date)
  - Notes (to add correction notes)
  - Customer field is disabled (cannot change)
- **Use Cases:**
  - Correct billing period if issued incorrectly
  - Adjust invoice amount if error in calculation
  - Extend due date if customer agreed
  - Add notes explaining the correction
- **Audit Trail:** Logs all changes with:
  - What was changed (old and new values)
  - Who made the change
  - When the change was made

**View:** `resources/views/invoices/edit.blade.php`

---

### 5. Update Payment Records (Corrections) ✅
**Requirement:** Can update invoice or payment records to correct errors before finalization.

**Implementation:**
- **Route:** `GET /payments/{payment}/edit` → Edit form
- **Route:** `PUT /payments/{payment}` → Update payment
- **Authorization:** `PaymentPolicy@update()`
  - Managers can edit payments in their department
  - NOT restricted to pending payments (unlike billing staff)
  - Can correct completed payment records if needed
- **Editable Fields:**
  - Payment amount (to correct recorded amount)
  - Payment date (to adjust transaction date)
  - Payment method (to correct method)
  - Reference number (check number, transaction ID)
  - Notes (to explain correction)
  - Invoice field is disabled (cannot reassign payment)
- **Use Cases:**
  - Correct payment amount if recorded incorrectly
  - Update payment date if timestamp was wrong
  - Adjust payment method
  - Add clarifying notes about the transaction
- **Audit Trail:** Logs all changes with:
  - What was corrected
  - Before and after values
  - Who made the correction
  - When correction was made

**View:** `resources/views/payments/edit.blade.php`

---

## Manager Dashboard Integration

The manager's dashboard at `/dashboard` also shows:
- Department-specific statistics
- Recent invoices in their department
- Recent payments in their department
- Quick links to:
  - Create invoices (forwarded to billing staff info)
  - View full reports
  - See overdue invoices
  - View pending payments

---

## Reports Accessible from Navigation

**Navbar Menu:**
- Reports dropdown → Summary
  - Shows the comprehensive manager report
  - Accessible to Managers and Admins only
  - Restricted to manager's department for managers
  - Shows all departments for admins

---

## Department-Level Data Isolation

**Security Feature:** All manager queries are automatically filtered to their department:

```php
// Automatic in all queries
$query->whereHas('customer', function ($q) {
    $q->where('department_id', Auth::user()->department_id);
});
```

**Protection:**
- Managers cannot see other departments' data
- Cannot create invoices for other departments
- Cannot record payments for other departments
- Cannot access reports for other departments

---

## Authorization Summary

| Action | Admin | Manager | Billing Staff | Cashier |
|--------|-------|---------|---------------|---------|
| View Department Invoices | ✅ All | ✅ Own Dept | ✅ Own Dept | ❌ |
| View Department Payments | ✅ All | ✅ Own Dept | ✅ Own Dept | ✅ Own Dept |
| Create Invoice | ✅ | ❌ | ✅ | ❌ |
| Edit Invoice | ✅ | ✅ Dept | ✅ Dept* | ❌ |
| Delete Invoice | ✅ | ❌ | ✅ * | ❌ |
| Mark Overdue | ✅ | ✅ Dept | ✅ Dept | ❌ |
| Log Payment | ✅ | ❌ | ✅ | ✅ |
| Edit Payment | ✅ | ✅ Dept | ✅ Dept** | ✅ Dept** |
| Delete Payment | ✅ | ❌ | ✅ ** | ❌ |
| View Reports | ✅ | ✅ Own | ❌ | ❌ |
| Mark Completed/Failed | ✅ | ❌ | ✅ | ✅ |

**Legend:**
- `Dept` = Department's records only
- `*` = Only if no payments recorded
- `**` = Only if payment is pending
- `Own` = Manager's own department only

---

## Business Rules for Managers

### Viewing Rules:
1. Can only see invoices from their assigned department
2. Can only see payments for their department's invoices
3. Cannot access other departments' data
4. Can view complete payment and invoice history

### Editing Rules:
1. Can edit invoices to correct errors (not restricted by payment status)
2. Can edit payments to correct errors (not restricted by payment status)
3. Cannot create new invoices (that's billing staff role)
4. Cannot delete records (for audit trail integrity)
5. Cannot reassign invoices or payments to different customers

### Reporting Rules:
1. Can generate reports for own department only
2. Reports show last 12 months of data
3. Can filter reports by various criteria
4. Reports auto-calculate collection rates
5. Overdue invoices highlighted in red

---

## Key Report Metrics

### Summary Dashboard Includes:

1. **Financial Summary**
   - Total amount billed
   - Total amount paid
   - Outstanding amount
   - Overdue amount

2. **Status Distribution**
   - Count and percentage of paid invoices
   - Count and percentage of partially paid
   - Count and percentage of unpaid
   - Count and percentage of overdue

3. **Payment Methods**
   - Cash, Check, Transfer, Card, Online
   - Count of transactions per method
   - Total collected per method

4. **Trends**
   - 12-month billing history
   - 12-month payment history
   - Monthly collection rates
   - Visual progress bars

5. **Alerts**
   - Overdue invoices table with days overdue
   - Days overdue highlighted in red badge
   - Remaining balance for each overdue invoice

6. **Recent Activity**
   - Last 10 invoices (click to view/edit)
   - Last 10 payments (click to view/edit)

---

## Testing the Manager Features

### Test Account:
```
Manager Account:
Email: manager@billing.com
Password: password
Department: Finance (or assigned department)
```

### Test Scenario:

1. **Login as Manager**
   - View dashboard (shows own department data)
   
2. **View Invoices**
   - Go to `/invoices`
   - Should only see Finance department invoices
   - Cannot see other departments

3. **Edit Invoice**
   - Click edit on any invoice
   - Can change billing period, amount, due date
   - Cannot change customer

4. **View Payments**
   - Go to `/payments`
   - Should only see Finance department payments
   - Filter by status/method

5. **Edit Payment**
   - Click edit on any payment
   - Can change amount, date, method
   - Cannot reassign to different invoice

6. **Generate Reports**
   - Go to `/reports/summary`
   - See all Finance department metrics
   - View overdue invoices table
   - See 12-month trends
   - See recent activity

---

## Features Summary

✅ **View Department Data:**
- All invoices for department
- All payments for department
- Complete transaction history

✅ **Generate Comprehensive Reports:**
- Financial summary metrics
- Status breakdowns
- Payment method analysis
- 12-month trends
- Overdue invoice list
- Recent activity views

✅ **Correct Errors:**
- Edit invoices before finalization
- Edit payments for corrections
- Add notes explaining changes
- Full audit trail of corrections

✅ **Department Isolation:**
- Automatic data filtering
- Cannot access other departments
- Secure multi-tenant experience

---

## Notes

- Managers are **supervisors**, not operators
- Cannot create invoices (delegate to billing staff)
- Cannot delete records (maintain audit trail)
- Cannot log payments directly (cashiers/billing staff)
- Primary focus: **oversight, reporting, and corrections**
- All actions are audited and logged

The manager role is designed for **department heads** and **supervisors** who need to monitor operations, analyze trends, and correct errors.
