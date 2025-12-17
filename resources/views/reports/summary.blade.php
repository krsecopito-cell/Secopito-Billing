@extends('layouts.app')

@section('title', 'Summary Report')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-chart-pie"></i> Summary Report</h1>
    <p>Financial overview and billing statistics</p>
</div>

<div class="alert alert-info">
    <i class="fas fa-info-circle"></i>
    <strong>Note:</strong> This is a summary report showing key metrics. For detailed analysis, please refer to the Dashboard or use the filtering options in Invoices and Payments sections.
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card success">
            <h5>Total Invoices</h5>
            <div class="stat-value">{{ \App\Models\Invoice::count() }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <h5>Total Billed Amount</h5>
            <div class="stat-value">${{ number_format(\App\Models\Invoice::sum('amount'), 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <h5>Total Paid</h5>
            <div class="stat-value">${{ number_format(\App\Models\Payment::where('status', 'completed')->sum('amount'), 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card danger">
            <h5>Overdue Invoices</h5>
            <div class="stat-value">{{ \App\Models\Invoice::overdue()->count() }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Invoice Status Breakdown</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Count</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $invoices = \App\Models\Invoice::selectRaw('status, COUNT(*) as count')
                        ->groupBy('status')
                        ->get();
                    $totalInvoices = \App\Models\Invoice::count();
                @endphp
                @foreach($invoices as $invoice)
                    <tr>
                        <td>
                            @if($invoice->status == 'paid')
                                <span class="badge badge-paid">Paid</span>
                            @elseif($invoice->status == 'partially_paid')
                                <span class="badge badge-partially_paid">Partially Paid</span>
                            @elseif($invoice->status == 'overdue')
                                <span class="badge badge-overdue">Overdue</span>
                            @else
                                <span class="badge badge-unpaid">Unpaid</span>
                            @endif
                        </td>
                        <td><strong>{{ $invoice->count }}</strong></td>
                        <td>{{ round(($invoice->count / max($totalInvoices, 1)) * 100, 1) }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header">Payment Method Distribution</div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Payment Method</th>
                    <th>Count</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $payments = \App\Models\Payment::selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
                        ->groupBy('payment_method')
                        ->get();
                @endphp
                @foreach($payments as $payment)
                    <tr>
                        <td>{{ ucfirst($payment->payment_method) }}</td>
                        <td>{{ $payment->count }}</td>
                        <td>${{ number_format($payment->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
