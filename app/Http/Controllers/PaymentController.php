<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Invoice;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Payment::class);

        $query = Payment::with(['invoice', 'recordedBy']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('payment_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('payment_date', '<=', $request->to_date);
        }

        // For managers, limit to their department
        if (Auth::user()->role === 'manager') {
            $query->whereHas('invoice.customer', function ($q) {
                $q->where('department_id', Auth::user()->department_id);
            });
        }

        $payments = $query->latest('payment_date')->paginate(15);

        return view('payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new payment
     */
    public function create(Request $request)
    {
        $this->authorize('create', Payment::class);

        $query = Invoice::with('customer')->where('status', '!=', 'paid');

        // For managers, limit to their department
        if (Auth::user()->role === 'manager') {
            $query->whereHas('customer', function ($q) {
                $q->where('department_id', Auth::user()->department_id);
            });
        }

        $invoices = $query->get();

        return view('payments.create', compact('invoices'));
    }

    /**
     * Store a newly created payment
     */
    public function store(Request $request)
    {
        $this->authorize('create', Payment::class);

        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,check,transfer,card,online,other',
            'payment_date' => 'required|date|before_or_equal:today',
            'reference_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $invoice = Invoice::findOrFail($validated['invoice_id']);
            $this->authorize('view', $invoice);

            // Validate amount doesn't exceed remaining balance
            if ($validated['amount'] > $invoice->remaining_balance) {
                return back()->with('error', 'Payment amount exceeds remaining balance. Maximum: $' . number_format($invoice->remaining_balance, 2));
            }

            $payment = Payment::create([
                'invoice_id' => $validated['invoice_id'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'payment_date' => $validated['payment_date'],
                'status' => 'pending',
                'reference_number' => $validated['reference_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'recorded_by' => Auth::id(),
            ]);

            // Log the action
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'create',
                'entity_type' => 'Payment',
                'entity_id' => $payment->id,
                'payment_id' => $payment->id,
                'invoice_id' => $invoice->id,
                'new_values' => $payment->toArray(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('payments.show', $payment)->with('success', 'Payment recorded successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error recording payment: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified payment
     */
    public function show(Payment $payment)
    {
        $this->authorize('view', $payment);

        return view('payments.show', compact('payment'));
    }

    /**
     * Show the form for editing the specified payment
     */
    public function edit(Payment $payment)
    {
        $this->authorize('update', $payment);

        if (!$payment->canBeModified()) {
            return back()->with('error', 'Can only modify pending payments');
        }

        return view('payments.edit', compact('payment'));
    }

    /**
     * Update the specified payment
     */
    public function update(Request $request, Payment $payment)
    {
        $this->authorize('update', $payment);

        if (!$payment->canBeModified()) {
            return back()->with('error', 'Can only modify pending payments');
        }

        $validated = $request->validate([
            'amount' => 'numeric|min:0.01',
            'payment_method' => 'in:cash,check,transfer,card,online,other',
            'payment_date' => 'date|before_or_equal:today',
            'reference_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $invoice = $payment->invoice;

            // Validate updated amount doesn't exceed remaining balance
            if (isset($validated['amount'])) {
                $totalOtherPayments = $invoice->payments()
                    ->where('id', '!=', $payment->id)
                    ->where('status', 'completed')
                    ->sum('amount');
                
                if ($validated['amount'] + $totalOtherPayments > $invoice->amount) {
                    return back()->with('error', 'Payment amount exceeds remaining balance');
                }
            }

            $oldValues = $payment->toArray();

            $payment->update($validated);

            // Log the action
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'update',
                'entity_type' => 'Payment',
                'entity_id' => $payment->id,
                'payment_id' => $payment->id,
                'invoice_id' => $invoice->id,
                'old_values' => $oldValues,
                'new_values' => $payment->toArray(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('payments.show', $payment)->with('success', 'Payment updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating payment: ' . $e->getMessage());
        }
    }

    /**
     * Delete the specified payment
     */
    public function destroy(Request $request, Payment $payment)
    {
        $this->authorize('delete', $payment);

        if (!$payment->canBeModified()) {
            return back()->with('error', 'Can only delete pending payments');
        }

        try {
            DB::beginTransaction();

            $invoice = $payment->invoice;

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'delete',
                'entity_type' => 'Payment',
                'entity_id' => $payment->id,
                'payment_id' => $payment->id,
                'invoice_id' => $invoice->id,
                'old_values' => $payment->toArray(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $payment->delete();

            DB::commit();

            return redirect()->route('payments.index')->with('success', 'Payment deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error deleting payment: ' . $e->getMessage());
        }
    }

    /**
     * Mark payment as completed
     */
    public function markAsCompleted(Request $request, Payment $payment)
    {
        $this->authorize('update', $payment);

        if ($payment->status !== 'pending') {
            return back()->with('error', 'Can only complete pending payments');
        }

        try {
            DB::beginTransaction();

            $payment->markAsCompleted();

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'mark_completed',
                'entity_type' => 'Payment',
                'entity_id' => $payment->id,
                'payment_id' => $payment->id,
                'invoice_id' => $payment->invoice_id,
                'old_values' => ['status' => 'pending'],
                'new_values' => ['status' => 'completed'],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return back()->with('success', 'Payment marked as completed!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Mark payment as failed
     */
    public function markAsFailed(Request $request, Payment $payment)
    {
        $this->authorize('update', $payment);

        if ($payment->status !== 'pending') {
            return back()->with('error', 'Can only fail pending payments');
        }

        try {
            DB::beginTransaction();

            $payment->markAsFailed();

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'mark_failed',
                'entity_type' => 'Payment',
                'entity_id' => $payment->id,
                'payment_id' => $payment->id,
                'invoice_id' => $payment->invoice_id,
                'old_values' => ['status' => 'pending'],
                'new_values' => ['status' => 'failed'],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return back()->with('success', 'Payment marked as failed!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
