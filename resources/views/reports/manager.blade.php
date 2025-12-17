@extends('layouts.app')

@section('title', 'Manager Report')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-chart-bar"></i> Department Report</h1>
        <p>Summary of billing and payment activity for {{ $department?->name ?? 'Your Department' }}</p>
    </div>
</div>

{{-- Key Metrics Row --}}
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted mb-1">Total Billed</h6>
                        <h3 class="text-primary mb-0">${{ number_format($totalBilled, 2) }}</h3>
                    </div>
                    <i class="fas fa-file-invoice-dollar fa-2x text-primary opacity-25"></i>
                </div>
                <small class="text-muted">{{ count($recentInvoices) }} invoices</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted mb-1">Total Paid</h6>
                        <h3 class="text-success mb-0">${{ number_format($totalPaid, 2) }}</h3>
                    </div>
                    <i class="fas fa-check-circle fa-2x text-success opacity-25"></i>
                </div>
                <small class="text-muted">{{ round(($totalBilled > 0 ? $totalPaid / $totalBilled * 100 : 0), 1) }}% collected</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted mb-1">Pending Payment</h6>
                        <h3 class="text-warning mb-0">${{ number_format($totalPending, 2) }}</h3>
                    </div>
                    <i class="fas fa-hourglass-half fa-2x text-warning opacity-25"></i>
                </div>
                <small class="text-muted">{{ round(($totalBilled > 0 ? $totalPending / $totalBilled * 100 : 0), 1) }}% outstanding</small>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-muted mb-1">Overdue Amount</h6>
                        <h3 class="text-danger mb-0">${{ number_format($overdueAmount, 2) }}</h3>
                    </div>
                    <i class="fas fa-exclamation-circle fa-2x text-danger opacity-25"></i>
                </div>
                <small class="text-muted">{{ $overdueCount }} overdue invoices</small>
            </div>
        </div>
    </div>
</div>

{{-- Invoice Status Breakdown --}}
<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-file-invoice-dollar"></i> Invoice Status Breakdown</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 col-md-3 mb-3">
                        <div class="stat-box">
                            <h4 class="text-success">{{ $paidCount }}</h4>
                            <small class="text-muted">Paid</small>
                            <p class="text-success mb-0">{{ round(($totalBilled > 0 ? $paidCount / ($paidCount + $partiallyPaidCount + $unpaidCount + $overdueCount) * 100 : 0), 0) }}%</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="stat-box">
                            <h4 class="text-warning">{{ $partiallyPaidCount }}</h4>
                            <small class="text-muted">Partial</small>
                            <p class="text-warning mb-0">{{ round(($totalBilled > 0 ? $partiallyPaidCount / ($paidCount + $partiallyPaidCount + $unpaidCount + $overdueCount) * 100 : 0), 0) }}%</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="stat-box">
                            <h4 class="text-info">{{ $unpaidCount }}</h4>
                            <small class="text-muted">Unpaid</small>
                            <p class="text-info mb-0">{{ round(($totalBilled > 0 ? $unpaidCount / ($paidCount + $partiallyPaidCount + $unpaidCount + $overdueCount) * 100 : 0), 0) }}%</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="stat-box">
                            <h4 class="text-danger">{{ $overdueCount }}</h4>
                            <small class="text-muted">Overdue</small>
                            <p class="text-danger mb-0">{{ round(($totalBilled > 0 ? $overdueCount / ($paidCount + $partiallyPaidCount + $unpaidCount + $overdueCount) * 100 : 0), 0) }}%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment Method Breakdown --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-credit-card"></i> Payment Methods Distribution</h5>
            </div>
            <div class="card-body">
                @if($paymentsByMethod->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Method</th>
                                    <th>Count</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($paymentsByMethod as $method => $data)
                                    <tr>
                                        <td>
                                            <span class="badge bg-info text-dark">
                                                {{ ucfirst($method) }}
                                            </span>
                                        </td>
                                        <td><strong>{{ $data['count'] }}</strong></td>
                                        <td><strong>${{ number_format($data['amount'], 2) }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0">No payments recorded</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Overdue Invoices --}}
@if($overdueInvoices->count() > 0)
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Overdue Invoices ({{ $overdueInvoices->count() }})</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Invoice #</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Days Overdue</th>
                            <th>Remaining</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($overdueInvoices as $invoice)
                            <tr>
                                <td>
                                    <a href="{{ route('invoices.show', $invoice) }}" class="text-decoration-none">
                                        <strong>{{ $invoice->invoice_number }}</strong>
                                    </a>
                                </td>
                                <td>{{ $invoice->customer->name }}</td>
                                <td>${{ number_format($invoice->amount, 2) }}</td>
                                <td>{{ $invoice->due_date->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge bg-danger">
                                        {{ $invoice->due_date->diffInDays(now()) }} days
                                    </span>
                                </td>
                                <td>
                                    <strong class="text-danger">
                                        ${{ number_format($invoice->remaining_balance, 2) }}
                                    </strong>
                                </td>
                                <td>
                                    <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

{{-- Monthly Billing Trend --}}
<div class="row mb-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> 12-Month Billing Trend</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Amount Billed</th>
                                <th>Amount Paid</th>
                                <th>Collection Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthlyData as $month => $data)
                                <tr>
                                    <td><strong>{{ $data['label'] }}</strong></td>
                                    <td>${{ number_format($data['billed'], 2) }}</td>
                                    <td class="text-success">${{ number_format($data['paid'], 2) }}</td>
                                    <td>
                                        @if($data['billed'] > 0)
                                            <div class="progress" style="height: 20px;">
                                                @php
                                                    $rate = ($data['paid'] / $data['billed']) * 100;
                                                @endphp
                                                <div class="progress-bar {{ $rate >= 80 ? 'bg-success' : ($rate >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                                     role="progressbar" style="width: {{ $rate }}%" 
                                                     aria-valuenow="{{ $rate }}" aria-valuemin="0" aria-valuemax="100">
                                                    {{ round($rate, 0) }}%
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted">--</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Recent Invoices & Payments --}}
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-file-invoice-dollar"></i> Recent Invoices</h5>
            </div>
            <div class="card-body p-0">
                @if($recentInvoices->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentInvoices as $invoice)
                                    <tr>
                                        <td>
                                            <a href="{{ route('invoices.show', $invoice) }}" class="text-decoration-none">
                                                {{ $invoice->invoice_number }}
                                            </a>
                                        </td>
                                        <td>{{ $invoice->customer->name }}</td>
                                        <td>${{ number_format($invoice->amount, 2) }}</td>
                                        <td>
                                            @if($invoice->status == 'paid')
                                                <span class="badge badge-paid">Paid</span>
                                            @elseif($invoice->status == 'partially_paid')
                                                <span class="badge badge-partially_paid">Partial</span>
                                            @elseif($invoice->status == 'overdue')
                                                <span class="badge badge-overdue">Overdue</span>
                                            @else
                                                <span class="badge badge-unpaid">Unpaid</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0 py-3">No invoices found</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-credit-card"></i> Recent Payments</h5>
            </div>
            <div class="card-body p-0">
                @if($recentPayments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentPayments as $payment)
                                    <tr>
                                        <td>
                                            <a href="{{ route('payments.show', $payment) }}" class="text-decoration-none">
                                                {{ $payment->invoice->invoice_number }}
                                            </a>
                                        </td>
                                        <td>${{ number_format($payment->amount, 2) }}</td>
                                        <td>
                                            <span class="badge bg-info text-dark">
                                                {{ ucfirst($payment->payment_method) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($payment->status == 'completed')
                                                <span class="badge badge-completed">Completed</span>
                                            @elseif($payment->status == 'pending')
                                                <span class="badge badge-pending">Pending</span>
                                            @else
                                                <span class="badge badge-failed">Failed</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center mb-0 py-3">No payments found</p>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.stat-card {
    border-left: 4px solid var(--bs-primary);
    transition: transform 0.2s, box-shadow 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.stat-box {
    padding: 15px;
    border-radius: 8px;
    background: #f8f9fa;
}

.stat-box h4 {
    font-weight: 700;
    margin-bottom: 5px;
}

.badge-paid {
    background-color: #28a745 !important;
    color: white !important;
}

.badge-partially_paid {
    background-color: #ffc107 !important;
    color: black !important;
}

.badge-unpaid {
    background-color: #17a2b8 !important;
    color: white !important;
}

.badge-overdue {
    background-color: #dc3545 !important;
    color: white !important;
}

.badge-completed {
    background-color: #28a745 !important;
    color: white !important;
}

.badge-pending {
    background-color: #ffc107 !important;
    color: black !important;
}

.badge-failed {
    background-color: #dc3545 !important;
    color: white !important;
}
</style>
@endsection
