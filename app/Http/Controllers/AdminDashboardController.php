<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Department;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        $this->authorize('viewAdmin');

        // User statistics
        $totalUsers = User::count();
        $billingStaff = User::where('role', 'billing_staff')->count();
        $managers = User::where('role', 'manager')->count();
        $admins = User::where('role', 'admin')->count();

        // Invoice statistics
        $totalInvoices = Invoice::count();
        $pendingInvoices = Invoice::where('status', 'pending')->count();
        $overdueInvoices = Invoice::where('status', 'overdue')->count();
        $paidInvoices = Invoice::where('status', 'paid')->count();

        // Payment statistics
        $totalPayments = Payment::count();
        $completedPayments = Payment::where('status', 'completed')->count();
        $failedPayments = Payment::where('status', 'failed')->count();

        // Recent activity
        $recentActivities = AuditLog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Recent users
        $recentUsers = User::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Departments
        $departments = Department::withCount('users')->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'billingStaff',
            'managers',
            'admins',
            'totalInvoices',
            'pendingInvoices',
            'overdueInvoices',
            'paidInvoices',
            'totalPayments',
            'completedPayments',
            'failedPayments',
            'recentActivities',
            'recentUsers',
            'departments'
        ));
    }

    /**
     * Show invoice deletion interface
     */
    public function deleteInvoices()
    {
        $this->authorize('viewAdmin');

        $invoices = Invoice::with('customer', 'department')
            ->paginate(20);

        return view('admin.invoices.delete', compact('invoices'));
    }

    /**
     * Permanently delete an invoice
     */
    public function destroyInvoice(Invoice $invoice)
    {
        $this->authorize('viewAdmin');

        $invoiceNumber = $invoice->invoice_number;

        // Log the deletion
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'model' => 'Invoice',
            'model_id' => $invoice->id,
            'details' => "Admin deleted invoice: {$invoiceNumber}",
        ]);

        // Delete associated payments first
        Payment::where('invoice_id', $invoice->id)->delete();

        // Delete the invoice
        $invoice->delete();

        return redirect()->route('admin.invoices.delete')
            ->with('success', "Invoice {$invoiceNumber} has been deleted.");
    }

    /**
     * Show payment deletion interface
     */
    public function deletePayments()
    {
        $this->authorize('viewAdmin');

        $payments = Payment::with('invoice')
            ->paginate(20);

        return view('admin.payments.delete', compact('payments'));
    }

    /**
     * Permanently delete a payment
     */
    public function destroyPayment(Payment $payment)
    {
        $this->authorize('viewAdmin');

        $paymentId = $payment->id;
        $invoiceId = $payment->invoice_id;

        // Log the deletion
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'model' => 'Payment',
            'model_id' => $payment->id,
            'details' => "Admin deleted payment ID: {$paymentId}",
        ]);

        // Delete the payment
        $payment->delete();

        // Check if invoice should be marked as pending again
        $invoice = Invoice::find($invoiceId);
        if ($invoice) {
            $remainingPayments = Payment::where('invoice_id', $invoiceId)
                ->where('status', 'completed')
                ->sum('amount');

            if ($remainingPayments < $invoice->amount) {
                $invoice->update(['status' => 'pending']);
            }
        }

        return redirect()->route('admin.payments.delete')
            ->with('success', "Payment ID {$paymentId} has been deleted.");
    }

    /**
     * Show clean up data interface
     */
    public function cleanUp()
    {
        $this->authorize('viewAdmin');

        $totalInvoices = Invoice::count();
        $totalPayments = Payment::count();
        $totalUsers = User::where('role', '!=', 'admin')->count();

        return view('admin.cleanup', compact(
            'totalInvoices',
            'totalPayments',
            'totalUsers'
        ));
    }

    /**
     * Delete all test data (invoices and payments)
     */
    public function deleteTestData(Request $request)
    {
        $this->authorize('viewAdmin');

        $request->validate([
            'confirm' => 'required|accepted',
        ], [
            'confirm.accepted' => 'You must confirm deletion of test data.',
        ]);

        // Log the action
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete',
            'model' => 'System',
            'model_id' => 0,
            'details' => 'Admin deleted all test invoices and payments',
        ]);

        // Count before deletion
        $invoiceCount = Invoice::count();
        $paymentCount = Payment::count();

        // Delete all payments first
        Payment::truncate();

        // Delete all invoices
        Invoice::truncate();

        return redirect()->route('admin.dashboard')
            ->with('success', "Deleted {$invoiceCount} invoices and {$paymentCount} payments. System cleaned up.");
    }
}
