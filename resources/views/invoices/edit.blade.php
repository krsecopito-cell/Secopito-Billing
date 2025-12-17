@extends('layouts.app')

@section('title', 'Edit Invoice - ' . $invoice->invoice_number)

@section('content')
<div class="page-header">
    <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm float-end">
        <i class="fas fa-arrow-left"></i> Back
    </a>
    <h1><i class="fas fa-edit"></i> Edit Invoice {{ $invoice->invoice_number }}</h1>
    <p>Update invoice details (before payment recorded)</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Invoice Details</div>
            <div class="card-body">
                @if($invoice->payments()->count() > 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Warning:</strong> This invoice has payments recorded. You can only update certain fields.
                    </div>
                @endif

                <form action="{{ route('invoices.update', $invoice) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Invoice Number</label>
                        <input type="text" class="form-control" value="{{ $invoice->invoice_number }}" disabled>
                        <small class="text-muted">Auto-generated, cannot be changed</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Customer</label>
                        <input type="text" class="form-control" value="{{ $invoice->customer->name }}" disabled>
                        <small class="text-muted">Cannot be changed</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Billing Period</label>
                            <input type="text" name="billing_period" class="form-control @error('billing_period') is-invalid @enderror" 
                                   value="{{ old('billing_period', $invoice->billing_period) }}">
                            @error('billing_period')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Amount</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" 
                                       placeholder="0.00" step="0.01" value="{{ old('amount', $invoice->amount) }}">
                            </div>
                            @error('amount')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" 
                               value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}">
                        @error('due_date')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                  rows="3">{{ old('notes', $invoice->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Invoice
                        </button>
                        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Invoice Summary</div>
            <div class="card-body">
                <div class="stat-item mb-3">
                    <small class="text-muted">Status</small>
                    <p>
                        @if($invoice->status == 'paid')
                            <span class="badge badge-paid"><i class="fas fa-check-circle"></i> Paid</span>
                        @elseif($invoice->status == 'partially_paid')
                            <span class="badge badge-partially_paid"><i class="fas fa-hourglass-half"></i> Partially Paid</span>
                        @elseif($invoice->status == 'overdue')
                            <span class="badge badge-overdue"><i class="fas fa-exclamation-circle"></i> Overdue</span>
                        @else
                            <span class="badge badge-unpaid"><i class="fas fa-clock"></i> Unpaid</span>
                        @endif
                    </p>
                </div>
                <hr>
                <div class="stat-item mb-3">
                    <small class="text-muted">Total Amount</small>
                    <p class="h5">${{ number_format($invoice->amount, 2) }}</p>
                </div>
                <div class="stat-item mb-3">
                    <small class="text-muted">Paid Amount</small>
                    <p class="h5 text-success">${{ number_format($invoice->total_paid, 2) }}</p>
                </div>
                <div class="stat-item">
                    <small class="text-muted">Remaining</small>
                    <p class="h5 text-danger">${{ number_format($invoice->remaining_balance, 2) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
