<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Authorization\AuthorizationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /**
     * Display a listing of invoices
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Invoice::class);

        $query = Invoice::with(['customer', 'createdBy', 'payments']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by customer
        if ($request->filled('customer')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer . '%');
            });
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('issued_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('issued_at', '<=', $request->to_date);
        }

        // Filter overdue
        if ($request->boolean('overdue_only')) {
            $query->overdue();
        }

        // For managers, limit to their department
        if (Auth::user()->role === 'manager') {
            $query->whereHas('customer', function ($q) {
                $q->where('department_id', Auth::user()->department_id);
            });
        }

        $invoices = $query->latest('issued_at')->paginate(15);

        return view('invoices.index', compact('invoices'));
    }

    /**
     * Show the form for creating a new invoice
     */
    public function create()
    {
        $this->authorize('create', Invoice::class);

        $customers = Customer::all();
        return view('invoices.create', compact('customers'));
    }

    /**
     * Store a newly created invoice
     */
    public function store(Request $request)
    {
        $this->authorize('create', Invoice::class);

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'billing_period' => 'required|string|max:50',
            'amount' => 'required|numeric|min:0.01',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Generate unique invoice number
            $invoiceNumber = 'INV-' . date('Y') . '-' . str_pad(Invoice::count() + 1, 6, '0', STR_PAD_LEFT);

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'customer_id' => $validated['customer_id'],
                'billing_period' => $validated['billing_period'],
                'amount' => $validated['amount'],
                'due_date' => $validated['due_date'],
                'status' => 'unpaid',
                'created_by' => Auth::id(),
                'notes' => $validated['notes'] ?? null,
            ]);

            // Log the action
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'create',
                'entity_type' => 'Invoice',
                'entity_id' => $invoice->id,
                'invoice_id' => $invoice->id,
                'new_values' => $invoice->toArray(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating invoice: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified invoice
     */
    public function show(Invoice $invoice)
    {
        $this->authorize('view', $invoice);

        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified invoice
     */
    public function edit(Invoice $invoice)
    {
        $this->authorize('update', $invoice);

        return view('invoices.edit', compact('invoice'));
    }

    /**
     * Update the specified invoice
     */
    public function update(Request $request, Invoice $invoice)
    {
        $this->authorize('update', $invoice);

        // Cannot update if payment has been recorded
        if ($invoice->payments()->count() > 0) {
            return back()->with('error', 'Cannot update invoice after payment has been recorded');
        }

        $validated = $request->validate([
            'billing_period' => 'string|max:50',
            'amount' => 'numeric|min:0.01',
            'due_date' => 'date|after:today',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $oldValues = $invoice->toArray();

            $invoice->update($validated);

            // Log the action
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'update',
                'entity_type' => 'Invoice',
                'entity_id' => $invoice->id,
                'invoice_id' => $invoice->id,
                'old_values' => $oldValues,
                'new_values' => $invoice->toArray(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating invoice: ' . $e->getMessage());
        }
    }

    /**
     * Delete the specified invoice
     */
    public function destroy(Request $request, Invoice $invoice)
    {
        $this->authorize('delete', $invoice);

        if (!$invoice->canBeDeleted()) {
            return back()->with('error', 'Cannot delete invoice. It must not have payments or be overdue.');
        }

        try {
            DB::beginTransaction();

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'delete',
                'entity_type' => 'Invoice',
                'entity_id' => $invoice->id,
                'invoice_id' => $invoice->id,
                'old_values' => $invoice->toArray(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            $invoice->delete();

            DB::commit();

            return redirect()->route('invoices.index')->with('success', 'Invoice deleted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error deleting invoice: ' . $e->getMessage());
        }
    }

    /**
     * Mark invoice as overdue
     */
    public function markAsOverdue(Request $request, Invoice $invoice)
    {
        $this->authorize('markOverdue', $invoice);

        if (!$invoice->isOverdue()) {
            return back()->with('error', 'Invoice is not yet overdue');
        }

        try {
            DB::beginTransaction();

            $invoice->markAsOverdue();

            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'mark_overdue',
                'entity_type' => 'Invoice',
                'entity_id' => $invoice->id,
                'invoice_id' => $invoice->id,
                'old_values' => ['status' => $invoice->getOriginal('status')],
                'new_values' => ['status' => 'overdue'],
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return back()->with('success', 'Invoice marked as overdue!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Get invoice summary/report
     */
    public function getSummary(Request $request)
    {
        $this->authorize('viewAny', Invoice::class);

        $query = Invoice::query();

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('issued_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('issued_at', '<=', $request->to_date);
        }

        // For managers, limit to their department
        if (Auth::user()->role === 'manager') {
            $query->whereHas('customer', function ($q) {
                $q->where('department_id', Auth::user()->department_id);
            });
        }

        $summary = [
            'total_invoices' => $query->count(),
            'total_billed' => $query->sum('amount'),
            'total_paid' => 0,
            'total_pending' => 0,
            'invoices_by_status' => [],
            'overdue_amount' => 0,
        ];

        // Get detailed breakdown
        $invoices = $query->get();
        foreach ($invoices as $invoice) {
            $totalPaid = $invoice->total_paid;
            $summary['total_paid'] += $totalPaid;
            if ($invoice->status !== 'paid') {
                $summary['total_pending'] += $invoice->amount - $totalPaid;
            }
            if ($invoice->isOverdue()) {
                $summary['overdue_amount'] += $invoice->remaining_balance;
            }
        }

        // Count by status
        $summary['invoices_by_status'] = $query->groupBy('status')
            ->selectRaw('status, count(*) as count, sum(amount) as amount')
            ->get()
            ->keyBy('status')
            ->toArray();

        return response()->json($summary);
    }
}
