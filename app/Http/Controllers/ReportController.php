<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display the reports page
     */
    public function index()
    {
        // Only managers and admins can access reports
        abort_unless(in_array(Auth::user()->role, ['manager', 'admin']), 403);
        
        return $this->generateManagerReport();
    }

    /**
     * Generate manager's department report
     */
    private function generateManagerReport()
    {
        $user = Auth::user();
        
        // Build queries based on role
        $invoiceQuery = Invoice::with(['customer', 'payments']);
        $paymentQuery = Payment::with(['invoice']);

        // Managers see only their department
        if ($user->role === 'manager') {
            $invoiceQuery->whereHas('customer', function ($q) use ($user) {
                $q->where('department_id', $user->department_id);
            });
            $paymentQuery->whereHas('invoice.customer', function ($q) use ($user) {
                $q->where('department_id', $user->department_id);
            });
        }

        // Get all invoices for the department
        $invoices = $invoiceQuery->get();
        $payments = $paymentQuery->get();

        // Calculate key metrics
        $totalBilled = $invoices->sum('amount');
        $totalPaid = $payments->where('status', 'completed')->sum('amount');
        $totalPending = $totalBilled - $totalPaid;
        
        // Count invoices by status
        $paidCount = $invoices->where('status', 'paid')->count();
        $partiallyPaidCount = $invoices->where('status', 'partially_paid')->count();
        $unpaidCount = $invoices->where('status', 'unpaid')->count();
        $overdueCount = $invoices->where('status', 'overdue')->count();

        // Get overdue invoices
        $overdueInvoices = $invoices->filter(function ($invoice) {
            return $invoice->isOverdue();
        })->values();

        // Get overdue amount
        $overdueAmount = $overdueInvoices->sum(function ($invoice) {
            return $invoice->remaining_balance;
        });

        // Get payment breakdown by method
        $paymentsByMethod = $payments->where('status', 'completed')->groupBy('payment_method')
            ->map(function ($items) {
                return [
                    'count' => $items->count(),
                    'amount' => $items->sum('amount'),
                ];
            });

        // Get recent invoices (last 10)
        $recentInvoices = $invoices->sortByDesc('created_at')->take(10);

        // Get recent payments (last 10)
        $recentPayments = $payments->sortByDesc('payment_date')->take(10);

        // Monthly billing data (last 12 months)
        $monthlyData = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthKey = $month->format('Y-m');
            $monthLabel = $month->format('M Y');

            $monthInvoices = $invoices->filter(function ($invoice) use ($month) {
                return $invoice->issued_at->format('Y-m') === $month->format('Y-m');
            });

            $monthPayments = $payments->filter(function ($payment) use ($month) {
                return $payment->payment_date->format('Y-m') === $month->format('Y-m') 
                       && $payment->status === 'completed';
            });

            $monthlyData[$monthKey] = [
                'label' => $monthLabel,
                'billed' => $monthInvoices->sum('amount'),
                'paid' => $monthPayments->sum('amount'),
            ];
        }

        // Prepare data for view
        $data = [
            'totalBilled' => $totalBilled,
            'totalPaid' => $totalPaid,
            'totalPending' => $totalPending,
            'paidCount' => $paidCount,
            'partiallyPaidCount' => $partiallyPaidCount,
            'unpaidCount' => $unpaidCount,
            'overdueCount' => $overdueCount,
            'overdueAmount' => $overdueAmount,
            'overdueInvoices' => $overdueInvoices,
            'paymentsByMethod' => $paymentsByMethod,
            'recentInvoices' => $recentInvoices,
            'recentPayments' => $recentPayments,
            'monthlyData' => $monthlyData,
            'department' => $user->department,
        ];

        return view('reports.manager', $data);
    }
}
