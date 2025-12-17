@extends('layouts.app')

@section('title', 'Manage Invoices')

@section('content')
<div class="container-fluid">
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1><i class="fas fa-file-invoice"></i> Manage Invoices</h1>
            <p>Delete test or invalid invoices</p>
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
            <h5 class="mb-0">All Invoices ({{ $invoices->total() }} total)</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 15%;">Invoice #</th>
                        <th style="width: 20%;">Customer</th>
                        <th style="width: 15%;">Amount</th>
                        <th style="width: 15%;">Status</th>
                        <th style="width: 15%;">Due Date</th>
                        <th style="width: 20%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                    <tr>
                        <td>
                            <strong>{{ $invoice->invoice_number }}</strong>
                        </td>
                        <td>
                            {{ $invoice->customer->name ?? 'N/A' }}
                            <br>
                            <small class="text-muted">{{ $invoice->department->name ?? 'N/A' }}</small>
                        </td>
                        <td>${{ number_format($invoice->amount, 2) }}</td>
                        <td>
                            @if($invoice->status === 'paid')
                                <span class="badge bg-success">Paid</span>
                            @elseif($invoice->status === 'overdue')
                                <span class="badge bg-danger">Overdue</span>
                            @else
                                <span class="badge bg-warning">Pending</span>
                            @endif
                        </td>
                        <td>
                            {{ $invoice->due_date ? $invoice->due_date->format('M d, Y') : 'N/A' }}
                        </td>
                        <td>
                            <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-sm btn-outline-primary" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $invoice->id }}" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal{{ $invoice->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">Delete Invoice</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p><strong>Invoice:</strong> {{ $invoice->invoice_number }}</p>
                                            <p><strong>Customer:</strong> {{ $invoice->customer->name ?? 'N/A' }}</p>
                                            <p><strong>Amount:</strong> ${{ number_format($invoice->amount, 2) }}</p>
                                            <p class="text-danger mb-0">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                <strong>This action cannot be undone!</strong>
                                            </p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form action="{{ route('admin.invoices.destroy', $invoice) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Delete Invoice</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox"></i> No invoices found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($invoices instanceof \Illuminate\Pagination\Paginator)
    <div class="d-flex justify-content-center mt-4">
        {{ $invoices->links() }}
    </div>
    @endif
</div>
@endsection
