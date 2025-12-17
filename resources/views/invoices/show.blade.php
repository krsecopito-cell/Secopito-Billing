@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-file-invoice-dollar"></i> Invoice {{ $invoice->invoice_number }}</h1>
        <p>Invoice Details and Payment History</p>
    </div>
    <div>
        @can('update', $invoice)
            <a href="{{ route('invoices.edit', $invoice) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
        @endcan
        <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        {{-- Invoice Details Card --}}
        <div class="card mb-4">
            <div class="card-header">Invoice Information</div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-muted">Customer</h6>
                        <p class="h5">{{ $invoice->customer->name }}</p>
                        @if($invoice->customer->email)
                            <small class="text-muted">{{ $invoice->customer->email }}</small>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted">Department</h6>
                        <p class="h5">{{ $invoice->customer->department->name ?? 'N/A' }}</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">Billing Period</h6>
                        <p class="h6">{{ $invoice->billing_period }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">Due Date</h6>
                        <p class="h6">{{ $invoice->due_date->format('M d, Y') }}
                            @if($invoice->isOverdue())
                                <span class="badge badge-danger ms-2">Overdue</span>
                            @endif
                        </p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">Issued Date</h6>
                        <p class="h6">{{ $invoice->issued_at->format('M d, Y') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">Created By</h6>
                        <p class="h6">{{ $invoice->createdBy->name }}</p>
                    </div>
                </div>

                @if($invoice->notes)
                    <hr>
                    <div class="alert alert-info">
                        <h6>Notes</h6>
                        <p class="mb-0">{{ $invoice->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Payment History Card --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Payment History</span>
                @can('create', App\Models\Payment::class)
                    <a href="{{ route('payments.create', ['invoice_id' => $invoice->id]) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Log Payment
                    </a>
                @endcan
            </div>
            <div class="card-body">
                @if($invoice->payments()->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Reference</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($invoice->payments as $payment)
                                    <tr>
                                        <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                                        <td><strong>${{ number_format($payment->amount, 2) }}</strong></td>
                                        <td>
                                            <small>{{ ucfirst($payment->payment_method) }}</small>
                                        </td>
                                        <td>
                                            <small>{{ $payment->reference_number ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            @if($payment->status == 'completed')
                                                <span class="badge badge-completed"><i class="fas fa-check"></i> Completed</span>
                                            @elseif($payment->status == 'pending')
                                                <span class="badge badge-pending"><i class="fas fa-hourglass-half"></i> Pending</span>
                                            @else
                                                <span class="badge badge-failed"><i class="fas fa-times"></i> Failed</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('payments.show', $payment) }}" class="btn btn-xs btn-info" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-inbox" style="font-size: 2rem; color: #ddd;"></i>
                        <p class="text-muted mt-2">No payments recorded yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Summary Sidebar --}}
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Amount Summary</div>
            <div class="card-body">
                <div class="stat-item mb-3 pb-3 border-bottom">
                    <small class="text-muted d-block mb-1">Total Amount</small>
                    <h3 class="text-primary">${{ number_format($invoice->amount, 2) }}</h3>
                </div>
                <div class="stat-item mb-3 pb-3 border-bottom">
                    <small class="text-muted d-block mb-1">Paid Amount</small>
                    <h3 class="text-success">${{ number_format($invoice->total_paid, 2) }}</h3>
                </div>
                <div class="stat-item">
                    <small class="text-muted d-block mb-1">Remaining Balance</small>
                    <h3 class="text-danger">${{ number_format($invoice->remaining_balance, 2) }}</h3>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Status</div>
            <div class="card-body text-center">
                @if($invoice->status == 'paid')
                    <span class="badge badge-paid" style="font-size: 1rem; padding: 10px 20px;">
                        <i class="fas fa-check-circle"></i> Paid
                    </span>
                @elseif($invoice->status == 'partially_paid')
                    <span class="badge badge-partially_paid" style="font-size: 1rem; padding: 10px 20px;">
                        <i class="fas fa-hourglass-half"></i> Partially Paid
                    </span>
                @elseif($invoice->status == 'overdue')
                    <span class="badge badge-overdue" style="font-size: 1rem; padding: 10px 20px;">
                        <i class="fas fa-exclamation-circle"></i> Overdue
                    </span>
                @else
                    <span class="badge badge-unpaid" style="font-size: 1rem; padding: 10px 20px;">
                        <i class="fas fa-clock"></i> Unpaid
                    </span>
                @endif
                
                @if($invoice->isOverdue() && $invoice->status != 'overdue')
                    <div class="mt-3">
                        <form action="{{ route('invoices.mark-overdue', $invoice) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Mark as overdue?')">
                                <i class="fas fa-flag"></i> Mark as Overdue
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        {{-- Payment Progress --}}
        @if($invoice->amount > 0)
            <div class="card">
                <div class="card-header">Payment Progress</div>
                <div class="card-body">
                    <div class="progress" style="height: 25px;">
                        @php
                            $percentage = $invoice->amount > 0 ? ($invoice->total_paid / $invoice->amount) * 100 : 0;
                        @endphp
                        <div class="progress-bar bg-success" style="width: {{ $percentage }}%">
                            {{ round($percentage, 1) }}%
                        </div>
                    </div>
                    <small class="text-muted mt-2 d-block">
                        {{ round($percentage, 1) }}% paid ({{ number_format($invoice->total_paid, 2) }} / {{ number_format($invoice->amount, 2) }})
                    </small>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
