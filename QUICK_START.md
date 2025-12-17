# Quick Start Guide - Billing System

## Setup in 5 Minutes

### Step 1: Create Database
Open MySQL (via phpMyAdmin or command line):
```sql
CREATE DATABASE billing;
```

### Step 2: Run Migrations
```bash
php artisan migrate
```

### Step 3: Seed Test Data
```bash
php artisan db:seed
```

### Step 4: Start Server
```bash
php artisan serve
```

### Step 5: Login
Visit: `http://localhost:8000`

**Test Accounts:**
- Admin: `admin@billing.com` / `password`
- Manager: `manager@billing.com` / `password`
- Billing Staff: `billing@billing.com` / `password`
- Cashier: `cashier@billing.com` / `password`

---

## Usage Examples

### Creating an Invoice
1. Click "Invoices" → "Create Invoice"
2. Select a customer from the dropdown
3. Enter billing period (e.g., "Jan 2025")
4. Enter amount and due date
5. Add optional notes
6. Click "Create Invoice"

**Result**: Invoice is created with auto-generated invoice number (INV-2025-000001)

### Recording a Payment
1. Click "Payments" → "Log Payment"
2. Select an invoice with outstanding balance
3. Enter payment amount (cannot exceed remaining balance)
4. Select payment method (cash, check, transfer, etc.)
5. Enter payment date
6. Add reference number (check #, receipt #, etc.)
7. Click "Log Payment"

**Note**: Payment starts as "Pending". Click "Mark as Completed" to finalize.

### Viewing Invoice Details
1. Click "Invoices"
2. Click the invoice number or eye icon
3. View payment history and status
4. See payment progress bar
5. Calculate remaining balance

### Marking Invoice as Overdue
1. View invoice details
2. If due date has passed, click "Mark as Overdue" button
3. System automatically updates status

### Dashboard Overview
- **Total Invoices**: Count of all created invoices
- **Total Billed**: Sum of all invoice amounts
- **Total Paid**: Sum of completed payments
- **Overdue Count**: Number of overdue invoices
- **Status Breakdown**: Visual chart of invoice statuses
- **Recent Activities**: Latest invoices and payments

---

## Role-Based Features

### Admin User
- Can see everything
- Can create/edit/delete anything
- Full system control

### Manager User
- View invoices/payments from their department
- Generate reports
- Update for corrections only
- Cannot delete

### Billing Staff
- Create and manage invoices
- Update unpaid invoices
- Delete unpaid invoices without payments
- Log payments
- See their department's data only

### Cashier
- View and log payments
- Edit pending payments
- See their department's invoices
- Cannot create invoices

---

## Common Tasks

### Task: Create Invoice for a Customer
```
1. Invoices menu → Create Invoice
2. Customer: Select from list
3. Billing Period: "December 2025"
4. Amount: "1500.00"
5. Due Date: Select date 30 days from now
6. Notes: Optional
7. Click Create Invoice
```

### Task: Record Payment
```
1. Payments menu → Log Payment
2. Invoice: Select outstanding invoice
3. Amount: Enter payment amount
4. Method: Select payment method
5. Reference: Enter check # or receipt #
6. Click Log Payment
7. Then click "Mark as Completed"
```

### Task: Find Overdue Invoices
```
1. Invoices menu
2. Filter by Status: "Overdue"
3. System shows all past-due invoices
4. Click to view details
5. Option to mark as overdue
```

### Task: Get Financial Summary
```
1. Dashboard (default homepage)
2. View stat cards showing:
   - Total Invoices
   - Total Billed
   - Total Paid
   - Overdue Count
3. Check status breakdown chart
4. View recent transactions
```

---

## Payment Methods Supported
- Cash
- Check
- Bank Transfer
- Card
- Online Payment
- Other

---

## Invoice Status Meanings

| Status | Meaning | Can Delete? | Can Update? |
|--------|---------|-------------|------------|
| Unpaid | No payments received | Yes* | Yes* |
| Partially Paid | Some payments received | No | No |
| Paid | Full amount paid | No | No |
| Overdue | Past due date, unpaid | No | No |
| Cancelled | Marked as void | No | No |

*Only before any payment is recorded

---

## Payment Status Meanings

| Status | Meaning | Can Edit? | Can Mark Complete? |
|--------|---------|-----------|-------------------|
| Pending | Recorded but not finalized | Yes | Yes |
| Completed | Payment confirmed | No | No |
| Failed | Payment failed/bounced | No | No |
| Cancelled | Cancelled by user | No | No |

---

## Tips & Best Practices

1. **Always Mark Payments as Completed** - Pending payments don't affect invoice status
2. **Use Reference Numbers** - Store check numbers, receipt numbers for audit trail
3. **Check Remaining Balance** - Payment amount must not exceed remaining balance
4. **Review Audit Trail** - All actions are logged with user, IP, and timestamp
5. **Department Filtering** - Managers/Staff only see their department's data
6. **Don't Delete Overdue Invoices** - System prevents deletion of overdue invoices
7. **Use Notes Field** - Add helpful context for future reference

---

## Troubleshooting

### "Cannot update invoice after payment recorded"
**Solution**: You can't edit invoices once a payment is added. Create a new invoice instead.

### "Payment amount exceeds remaining balance"
**Solution**: Enter a smaller amount or check if invoice is already fully paid.

### "Cannot delete this invoice"
**Solution**: Invoice has payments or is overdue. Can't delete these.

### "Permission denied" error
**Solution**: Your role doesn't allow this action. Contact administrator.

### Database Errors
**Solution**: Run migrations: `php artisan migrate:fresh --seed`

---

## Keyboard Shortcuts

- Create Invoice: Quick link in navbar under "Invoices"
- Log Payment: Quick link in navbar under "Payments"
- Dashboard: Click logo or "Dashboard" in navbar
- Logout: Click username → Logout

---

## Screen Resolution
- Desktop: 1920x1080 or higher recommended
- Tablet: 768px width minimum
- Mobile: Responsive design (not optimized for mobile yet)

---

For detailed documentation, see: `BILLING_SYSTEM_GUIDE.md`
