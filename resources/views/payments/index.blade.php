@extends('layouts.app')

@section('title', 'Payments')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-credit-card"></i> Payments</h1>
        <p>Manage all payment transactions</p>
    </div>
    @can('create', App\Models\Payment::class)
        <a href="{{ route('payments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Log Payment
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
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-select">
                    <option value="">All Methods</option>
                    <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="check" {{ request('payment_method') == 'check' ? 'selected' : '' }}>Check</option>
                    <option value="transfer" {{ request('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                    <option value="card" {{ request('payment_method') == 'card' ? 'selected' : '' }}>Card</option>
                    <option value="online" {{ request('payment_method') == 'online' ? 'selected' : '' }}>Online</option>
                </select>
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
                <a href="{{ route('payments.index') }}" class="btn btn-secondary">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </form>

        @if($payments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Payment Date</th>
                            <th>Method</th>
                            <th>Reference</th>
                            <th>Status</th>
                            <th>Recorded By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td>
                                    <a href="{{ route('invoices.show', $payment->invoice) }}" class="text-decoration-none">
                                        <strong>{{ $payment->invoice->invoice_number }}</strong>
                                    </a>
                                </td>
                                <td>{{ $payment->invoice->customer->name }}</td>
                                <td><strong>${{ number_format($payment->amount, 2) }}</strong></td>
                                <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                                <td><span class="badge bg-info text-dark">{{ ucfirst($payment->payment_method) }}</span></td>
                                <td>{{ $payment->reference_number ?? '---' }}</td>
                                <td>
                                    @if($payment->status == 'completed')
                                        <span class="badge badge-completed"><i class="fas fa-check-circle"></i> Completed</span>
                                    @elseif($payment->status == 'pending')
                                        <span class="badge badge-pending"><i class="fas fa-hourglass-half"></i> Pending</span>
                                    @else
                                        <span class="badge badge-failed"><i class="fas fa-times-circle"></i> Failed</span>
                                    @endif
                                </td>
                                <td>{{ $payment->recordedBy->name }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @can('update', $payment)
                                            @if($payment->canBeModified())
                                                <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $payments->links('pagination::bootstrap-5') }}
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox" style="font-size: 3rem; color: #ddd;"></i>
                <p class="text-muted mt-3">No payments found</p>
            </div>
        @endif
    </div>
</div>
@endsection
