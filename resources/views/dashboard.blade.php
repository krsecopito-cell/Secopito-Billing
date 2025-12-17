@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
    <p>Welcome back, {{ auth()->user()->name }}! Here's an overview of your billing system.</p>
</div>

{{-- Statistics Cards --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <h5>Total Invoices</h5>
            <div class="stat-value">{{ $totalInvoices }}</div>
            <small class="text-muted">This month: {{ $monthInvoices }}</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <h5>Total Billed</h5>
            <div class="stat-value">${{ number_format($totalBilled, 2) }}</div>
            <small class="text-muted">Outstanding: ${{ number_format($totalPending, 2) }}</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <h5>Total Paid</h5>
            <div class="stat-value">${{ number_format($totalPaid, 2) }}</div>
            <small class="text-muted">{{ round(($totalPaid / max($totalBilled, 1)) * 100, 1) }}% collection rate</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card danger">
            <h5>Overdue</h5>
            <div class="stat-value">{{ $overdueCount }}</div>
            <small class="text-muted">Amount: ${{ number_format($overdueAmount, 2) }}</small>
        </div>
    </div>
</div>

<div class="row">
    {{-- Recent Invoices --}}
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent Invoices</span>
                <a href="{{ route('invoices.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                @if($recentInvoices->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Due Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentInvoices as $invoice)
                                    <tr>
                                        <td><strong>{{ $invoice->invoice_number }}</strong></td>
                                        <td>{{ $invoice->customer->name }}</td>
                                        <td>${{ number_format($invoice->amount, 2) }}</td>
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
                                        <td>
                                            {{ $invoice->due_date->format('M d, Y') }}
                                            @if($invoice->isOverdue())
                                                <br><small class="text-danger">Overdue</small>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-xs btn-info" title="View">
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
                        <p class="text-muted">No invoices yet</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Recent Payments --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent Payments</span>
                <a href="{{ route('payments.index') }}" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                @if($recentPayments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                    <th>Payment Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentPayments as $payment)
                                    <tr>
                                        <td><strong>{{ $payment->invoice->invoice_number }}</strong></td>
                                        <td>${{ number_format($payment->amount, 2) }}</td>
                                        <td>{{ ucfirst($payment->payment_method) }}</td>
                                        <td>
                                            @if($payment->status == 'completed')
                                                <span class="badge badge-completed">Completed</span>
                                            @elseif($payment->status == 'pending')
                                                <span class="badge badge-pending">Pending</span>
                                            @else
                                                <span class="badge badge-failed">Failed</span>
                                            @endif
                                        </td>
                                        <td>{{ $payment->payment_date->format('M d, Y') }}</td>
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
                        <p class="text-muted">No payments yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Sidebar Stats --}}
    <div class="col-lg-4">
        {{-- Invoice Status Breakdown --}}
        <div class="card mb-4">
            <div class="card-header">Invoice Status</div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Unpaid</span>
                        <span class="badge bg-danger">{{ $statusBreakdown['unpaid'] ?? 0 }}</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-danger" style="width: {{ ($statusBreakdown['unpaid'] ?? 0) / max($totalInvoices, 1) * 100 }}%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Partially Paid</span>
                        <span class="badge bg-warning">{{ $statusBreakdown['partially_paid'] ?? 0 }}</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-warning" style="width: {{ ($statusBreakdown['partially_paid'] ?? 0) / max($totalInvoices, 1) * 100 }}%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Paid</span>
                        <span class="badge bg-success">{{ $statusBreakdown['paid'] ?? 0 }}</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: {{ ($statusBreakdown['paid'] ?? 0) / max($totalInvoices, 1) * 100 }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Overdue</span>
                        <span class="badge bg-danger">{{ $statusBreakdown['overdue'] ?? 0 }}</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-dark" style="width: {{ ($statusBreakdown['overdue'] ?? 0) / max($totalInvoices, 1) * 100 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="card mb-4">
            <div class="card-header">Quick Actions</div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    @can('create', App\Models\Invoice::class)
                        <a href="{{ route('invoices.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create Invoice
                        </a>
                    @endcan
                    @can('create', App\Models\Payment::class)
                        <a href="{{ route('payments.create') }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Log Payment
                        </a>
                    @endcan
                    @if(auth()->user()->isManager() || auth()->user()->isAdmin())
                        <a href="{{ route('reports.summary') }}" class="btn btn-info">
                            <i class="fas fa-chart-pie"></i> View Reports
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- User Info --}}
        <div class="card">
            <div class="card-header">Your Profile</div>
            <div class="card-body">
                <p><strong>{{ auth()->user()->name }}</strong></p>
                <p class="text-muted">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</p>
                @if(auth()->user()->department)
                    <p class="text-muted">{{ auth()->user()->department->name }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
