@extends('layouts.app')

@section('title', 'Invoices')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-file-invoice-dollar"></i> Invoices</h1>
        <p>Manage all invoices and track payments</p>
    </div>
    @can('create', App\Models\Invoice::class)
        <a href="{{ route('invoices.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create Invoice
        </a>
    @endcan
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                    <option value="partially_paid" {{ request('status') == 'partially_paid' ? 'selected' : '' }}>Partially Paid</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Customer</label>
                <input type="text" name="customer" class="form-control" placeholder="Search customer..." value="{{ request('customer') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">From Date</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">To Date</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </form>

        @if($invoices->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Customer</th>
                            <th>Billing Period</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Paid Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                            <tr>
                                <td><strong>{{ $invoice->invoice_number }}</strong></td>
                                <td>{{ $invoice->customer->name }}</td>
                                <td>{{ $invoice->billing_period }}</td>
                                <td><strong>${{ number_format($invoice->amount, 2) }}</strong></td>
                                <td>
                                    {{ \Carbon\Carbon::parse($invoice->due_date)->format('M d, Y') }}
                                    @if($invoice->isOverdue())
                                        <br><small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Overdue</small>
                                    @endif
                                </td>
                                <td>
                                    @if($invoice->status == 'paid')
                                        <span class="badge badge-paid"><i class="fas fa-check-circle"></i> Paid</span>
                                    @elseif($invoice->status == 'partially_paid')
                                        <span class="badge badge-partially_paid"><i class="fas fa-hourglass-half"></i> Partially Paid</span>
                                    @elseif($invoice->status == 'overdue')
                                        <span class="badge badge-overdue"><i class="fas fa-exclamation-circle"></i> Overdue</span>
                                    @else
                                        <span class="badge badge-unpaid"><i class="fas fa-clock"></i> Unpaid</span>
                                    @endif
                                </td>
                                <td>${{ number_format($invoice->total_paid, 2) }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @can('update', $invoice)
                                            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                        @if($invoice->isOverdue() && $invoice->status != 'overdue')
                                            <form action="{{ route('invoices.mark-overdue', $invoice) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger" title="Mark Overdue" onclick="return confirm('Mark as overdue?')">
                                                    <i class="fas fa-flag"></i>
                                                </button>
                                            </form>
                                        @endif
                                        @can('delete', $invoice)
                                            <form action="{{ route('invoices.destroy', $invoice) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $invoices->links('pagination::bootstrap-5') }}
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox" style="font-size: 3rem; color: #ddd;"></i>
                <p class="text-muted mt-3">No invoices found</p>
            </div>
        @endif
    </div>
</div>
@endsection
