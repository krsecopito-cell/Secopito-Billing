@extends('layouts.app')

@section('title', 'Payment Details')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-credit-card"></i> Payment Details</h1>
        <p>Transaction Information and Status</p>
    </div>
    <div>
        <a href="{{ route('payments.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">Payment Information</div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Invoice</h6>
                        <p class="h5">
                            <a href="{{ route('invoices.show', $payment->invoice) }}" class="text-decoration-none">
                                {{ $payment->invoice->invoice_number }}
                            </a>
                        </p>
                        <small class="text-muted">Customer: {{ $payment->invoice->customer->name }}</small>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Amount</h6>
                        <p class="h5">${{ number_format($payment->amount, 2) }}</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">Payment Date</h6>
                        <p class="h6">{{ $payment->payment_date->format('M d, Y h:i A') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">Payment Method</h6>
                        <p class="h6">{{ ucfirst($payment->payment_method) }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">Reference Number</h6>
                        <p class="h6">{{ $payment->reference_number ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">Recorded By</h6>
                        <p class="h6">{{ $payment->recordedBy->name }}</p>
                    </div>
                </div>

                @if($payment->notes)
                    <hr>
                    <div class="alert alert-info">
                        <h6>Notes</h6>
                        <p class="mb-0">{{ $payment->notes }}</p>
                    </div>
                @endif

                <hr>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">Created At</h6>
                        <p class="h6">{{ $payment->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">Last Updated</h6>
                        <p class="h6">{{ $payment->updated_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Payment Actions --}}
        @if($payment->status == 'pending')
            <div class="card">
                <div class="card-header">Payment Actions</div>
                <div class="card-body">
                    <p class="text-muted mb-3">Mark this payment as completed or failed:</p>
                    <div class="d-flex gap-2">
                        <form action="{{ route('payments.mark-completed', $payment) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirm('Mark payment as completed?')">
                                <i class="fas fa-check-circle"></i> Mark as Completed
                            </button>
                        </form>
                        <form action="{{ route('payments.mark-failed', $payment) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Mark payment as failed?')">
                                <i class="fas fa-times-circle"></i> Mark as Failed
                            </button>
                        </form>
                        @can('update', $payment)
                            <a href="{{ route('payments.edit', $payment) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        @endcan
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Summary Sidebar --}}
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Status</div>
            <div class="card-body text-center">
                @if($payment->status == 'completed')
                    <span class="badge badge-completed" style="font-size: 1rem; padding: 10px 20px;">
                        <i class="fas fa-check-circle"></i> Completed
                    </span>
                @elseif($payment->status == 'pending')
                    <span class="badge badge-pending" style="font-size: 1rem; padding: 10px 20px;">
                        <i class="fas fa-hourglass-half"></i> Pending
                    </span>
                @else
                    <span class="badge badge-failed" style="font-size: 1rem; padding: 10px 20px;">
                        <i class="fas fa-times-circle"></i> Failed
                    </span>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Invoice Summary</div>
            <div class="card-body">
                <div class="stat-item mb-3 pb-3 border-bottom">
                    <small class="text-muted d-block mb-1">Invoice Total</small>
                    <h5 class="text-primary">${{ number_format($payment->invoice->amount, 2) }}</h5>
                </div>
                <div class="stat-item mb-3 pb-3 border-bottom">
                    <small class="text-muted d-block mb-1">Total Paid</small>
                    <h5 class="text-success">${{ number_format($payment->invoice->total_paid, 2) }}</h5>
                </div>
                <div class="stat-item">
                    <small class="text-muted d-block mb-1">Remaining</small>
                    <h5 class="text-danger">${{ number_format($payment->invoice->remaining_balance, 2) }}</h5>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Invoice Status</div>
            <div class="card-body text-center">
                @if($payment->invoice->status == 'paid')
                    <span class="badge badge-paid" style="font-size: 0.9rem;">Paid</span>
                @elseif($payment->invoice->status == 'partially_paid')
                    <span class="badge badge-partially_paid" style="font-size: 0.9rem;">Partially Paid</span>
                @elseif($payment->invoice->status == 'overdue')
                    <span class="badge badge-overdue" style="font-size: 0.9rem;">Overdue</span>
                @else
                    <span class="badge badge-unpaid" style="font-size: 0.9rem;">Unpaid</span>
                @endif
                <p class="text-muted mt-2 mb-0">
                    <a href="{{ route('invoices.show', $payment->invoice) }}" class="text-decoration-none">
                        View full invoice
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
