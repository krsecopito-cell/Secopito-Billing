@extends('layouts.app')

@section('title', 'Create Invoice')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-file-invoice-dollar"></i> Create New Invoice</h1>
    <p>Issue a new invoice to a customer</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Invoice Details</div>
            <div class="card-body">
                <form action="{{ route('invoices.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Customer *</label>
                            <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                                <option value="">-- Select Customer --</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} ({{ $customer->department->name ?? 'N/A' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Billing Period *</label>
                            <input type="text" name="billing_period" class="form-control @error('billing_period') is-invalid @enderror" 
                                   placeholder="e.g., Jan 2025 or 2025-01" value="{{ old('billing_period') }}" required>
                            @error('billing_period')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Amount *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" 
                                       placeholder="0.00" step="0.01" value="{{ old('amount') }}" required>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Due Date *</label>
                            <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" 
                                   value="{{ old('due_date') }}" required>
                            @error('due_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                  rows="3" placeholder="Add any additional notes...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Invoice
                        </button>
                        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Invoice Information</div>
            <div class="card-body">
                <div class="info-item mb-3">
                    <small class="text-muted">Invoice Number Format:</small>
                    <p><strong>INV-YYYY-XXXXXX</strong></p>
                </div>
                <div class="info-item">
                    <small class="text-muted">Tips:</small>
                    <ul style="font-size: 0.9rem;">
                        <li>Invoice number is auto-generated</li>
                        <li>Due date must be in the future</li>
                        <li>Amount must be greater than 0</li>
                        <li>All invoices start as "Unpaid"</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
