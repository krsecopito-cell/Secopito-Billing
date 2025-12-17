@extends('layouts.app')

@section('title', 'Manage Payments')

@section('content')
<div class="container-fluid">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1><i class="fas fa-credit-card"></i> Manage Payments</h1>
            <p>Delete test or invalid payment records</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Payments ({{ $payments->total() }} total)</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 10%;">Payment ID</th>
                        <th style="width: 15%;">Invoice #</th>
                        <th style="width: 15%;">Amount</th>
                        <th style="width: 15%;">Method</th>
                        <th style="width: 15%;">Status</th>
                        <th style="width: 15%;">Date</th>
                        <th style="width: 15%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr>
                        <td>
                            <strong>#{{ $payment->id }}</strong>
                        </td>
                        <td>
                            @if($payment->invoice)
                                <a href="{{ route('invoices.show', $payment->invoice) }}" class="text-decoration-none">
                                    {{ $payment->invoice->invoice_number }}
                                </a>
                            @else
                                <span class="text-muted">Deleted Invoice</span>
                            @endif
                        </td>
                        <td>${{ number_format($payment->amount, 2) }}</td>
                        <td>
                            <span class="badge bg-light text-dark">
                                {{ ucfirst($payment->payment_method) }}
                            </span>
                        </td>
                        <td>
                            @if($payment->status === 'completed')
                                <span class="badge bg-success">Completed</span>
                            @elseif($payment->status === 'failed')
                                <span class="badge bg-danger">Failed</span>
                            @else
                                <span class="badge bg-warning">Pending</span>
                            @endif
                        </td>
                        <td>
                            {{ $payment->created_at->format('M d, Y H:i') }}
                        </td>
                        <td>
                            <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-outline-primary" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $payment->id }}" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal{{ $payment->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">Delete Payment</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Payment ID:</strong> {{ $payment->id }}</p>
                                            <p><strong>Invoice:</strong> 
                                                @if($payment->invoice)
                                                    {{ $payment->invoice->invoice_number }}
                                                @else
                                                    <span class="text-muted">Deleted</span>
                                                @endif
                                            </p>
                                            <p><strong>Amount:</strong> ${{ number_format($payment->amount, 2) }}</p>
                                            <p><strong>Method:</strong> {{ ucfirst($payment->payment_method) }}</p>
                                            <p><strong>Status:</strong> {{ ucfirst($payment->status) }}</p>
                                            <p class="text-danger mb-0">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                <strong>This action cannot be undone!</strong>
                                            </p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete Payment</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox"></i> No payments found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($payments instanceof \Illuminate\Pagination\Paginator)
    <div class="d-flex justify-content-center mt-4">
        {{ $payments->links() }}
    </div>
    @endif
</div>
@endsection
