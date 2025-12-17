@extends('layouts.app')

@section('title', 'Log Payment')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-credit-card"></i> Log Payment</h1>
    <p>Record a new payment transaction</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Payment Details</div>
            <div class="card-body">
                <form action="{{ route('payments.store') }}" method="POST">
                    @csrf

                    {{-- Invoice Selection or Display --}}
                    <div class="mb-3">
                        <label class="form-label">Invoice *</label>
                        @if(request('invoice_id'))
                            @php
                                $invoice = \App\Models\Invoice::find(request('invoice_id'));
                            @endphp
                            <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                            <div class="alert alert-info d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $invoice->invoice_number }}</strong> - {{ $invoice->customer->name }}<br>
                                    <small>Amount: ${{ number_format($invoice->amount, 2) }} | Paid: ${{ number_format($invoice->total_paid, 2) }} | Remaining: ${{ number_format($invoice->remaining_balance, 2) }}</small>
                                </div>
                                <a href="{{ route('payments.create') }}" class="btn btn-sm btn-secondary">Change</a>
                            </div>
                        @else
                            <select name="invoice_id" class="form-select @error('invoice_id') is-invalid @enderror" required 
                                    onchange="updateInvoiceInfo()">
                                <option value="">-- Select Invoice --</option>
                                @foreach($invoices as $inv)
                                    <option value="{{ $inv->id }}" {{ old('invoice_id') == $inv->id ? 'selected' : '' }}>
                                        {{ $inv->invoice_number }} - {{ $inv->customer->name }} (Balance: ${{ number_format($inv->remaining_balance, 2) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('invoice_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        @endif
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
                            <label class="form-label">Payment Date *</label>
                            <input type="date" name="payment_date" class="form-control @error('payment_date') is-invalid @enderror" 
                                   value="{{ old('payment_date', date('Y-m-d')) }}" required>
                            @error('payment_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Payment Method *</label>
                            <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                <option value="">-- Select Method --</option>
                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Check</option>
                                <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Card</option>
                                <option value="online" {{ old('payment_method') == 'online' ? 'selected' : '' }}>Online Payment</option>
                                <option value="other" {{ old('payment_method') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Reference Number</label>
                            <input type="text" name="reference_number" class="form-control @error('reference_number') is-invalid @enderror" 
                                   placeholder="e.g., Check #, Transaction ID" value="{{ old('reference_number') }}">
                            <small class="text-muted">Check number, receipt number, or transaction ID</small>
                            @error('reference_number')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                  rows="3" placeholder="Add any notes about this payment...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Log Payment
                        </button>
                        <a href="{{ route('payments.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Payment Information</div>
            <div class="card-body">
                <div class="info-item mb-3">
                    <small class="text-muted">Status After Recording:</small>
                    <p><strong>Pending</strong> (must be marked as completed)</p>
                </div>
                <div class="info-item">
                    <small class="text-muted">Tips:</small>
                    <ul style="font-size: 0.9rem;">
                        <li>Payment will start as "Pending"</li>
                        <li>Must be marked as "Completed" to affect invoice</li>
                        <li>Amount cannot exceed remaining balance</li>
                        <li>Keep reference numbers for records</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
