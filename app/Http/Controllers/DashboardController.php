<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard
     */
    public function index()
    {
        $user = Auth::user();
        $query = Invoice::query();
        $paymentQuery = Payment::query();

        // Apply department filters for non-admin users
        if ($user->role === 'manager') {
            $query->whereHas('customer', function ($q) use ($user) {
                $q->where('department_id', $user->department_id);
            });
            $paymentQuery->whereHas('invoice.customer', function ($q) use ($user) {
                $q->where('department_id', $user->department_id);
            });
        } elseif ($user->role === 'billing_staff') {
            $query->whereHas('customer', function ($q) use ($user) {
                $q->where('department_id', $user->department_id);
            });
            $paymentQuery->whereHas('invoice.customer', function ($q) use ($user) {
                $q->where('department_id', $user->department_id);
            });
        }

        // Get statistics
        $totalInvoices = $query->count();
        $monthInvoices = $query->whereMonth('issued_at', Carbon::now()->month)
                              ->whereYear('issued_at', Carbon::now()->year)
                              ->count();

        $totalBilled = $query->sum('amount');
        $totalPaid = $paymentQuery->where('status', 'completed')->sum('amount');
        $totalPending = $totalBilled - $totalPaid;

        $overdueInvoices = $query->overdue()->get();
        $overdueCount = $overdueInvoices->count();
        $overdueAmount = $overdueInvoices->sum(function ($invoice) {
            return $invoice->remaining_balance;
        });

        // Status breakdown
        $statusBreakdown = $query->selectRaw('status, count(*) as count')
                                 ->groupBy('status')
                                 ->pluck('count', 'status')
                                 ->toArray();

        // Recent data
        $recentInvoices = $query->with('customer')
                               ->latest('issued_at')
                               ->limit(5)
                               ->get();

        $recentPayments = $paymentQuery->with('invoice')
                                      ->latest('payment_date')
                                      ->limit(5)
                                      ->get();

        return view('dashboard', [
            'totalInvoices' => $totalInvoices,
            'monthInvoices' => $monthInvoices,
            'totalBilled' => $totalBilled,
            'totalPaid' => $totalPaid,
            'totalPending' => $totalPending,
            'overdueCount' => $overdueCount,
            'overdueAmount' => $overdueAmount,
            'statusBreakdown' => $statusBreakdown,
            'recentInvoices' => $recentInvoices,
            'recentPayments' => $recentPayments,
        ]);
    }
}
