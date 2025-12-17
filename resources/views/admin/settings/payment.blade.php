@extends('layouts.app')

@section('title', 'Payment Settings')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-cog"></i> System Settings</h1>
        <p>Configure invoice numbering, payment terms, and system defaults</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 mb-3">
        <div class="list-group sticky-top" style="top: 20px;">
            <a href="{{ route('admin.settings.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.settings.index') ? 'active' : '' }}">
                <i class="fas fa-sliders-h"></i> General Settings
            </a>
            <a href="{{ route('admin.settings.templates') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.settings.templates') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i> Invoice Templates
            </a>
            <a href="{{ route('admin.settings.payment') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.settings.payment') ? 'active' : '' }}">
                <i class="fas fa-credit-card"></i> Payment Settings
            </a>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-credit-card"></i> Payment Settings</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong><i class="fas fa-exclamation-circle"></i> Validation Error!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('admin.settings.updatePayment') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h6 class="mb-3 text-muted">Accepted Payment Methods</h6>
                    
                    @php
                        $acceptedMethods = isset($settings['accepted_payment_methods']) 
                            ? json_decode($settings['accepted_payment_methods'], true) 
                            : ['cash', 'check', 'transfer', 'card', 'online'];
                    @endphp

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-check mb-2">
                                <input type="checkbox" name="accepted_payment_methods[]" class="form-check-input" 
                                       id="methodCash" value="cash" {{ in_array('cash', $acceptedMethods) ? 'checked' : '' }}>
                                <label class="form-check-label" for="methodCash">
                                    <i class="fas fa-money-bill"></i> Cash
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input type="checkbox" name="accepted_payment_methods[]" class="form-check-input" 
                                       id="methodCheck" value="check" {{ in_array('check', $acceptedMethods) ? 'checked' : '' }}>
                                <label class="form-check-label" for="methodCheck">
                                    <i class="fas fa-receipt"></i> Check
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input type="checkbox" name="accepted_payment_methods[]" class="form-check-input" 
                                       id="methodTransfer" value="transfer" {{ in_array('transfer', $acceptedMethods) ? 'checked' : '' }}>
                                <label class="form-check-label" for="methodTransfer">
                                    <i class="fas fa-exchange-alt"></i> Bank Transfer
                                </label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-check mb-2">
                                <input type="checkbox" name="accepted_payment_methods[]" class="form-check-input" 
                                       id="methodCard" value="card" {{ in_array('card', $acceptedMethods) ? 'checked' : '' }}>
                                <label class="form-check-label" for="methodCard">
                                    <i class="fas fa-credit-card"></i> Credit/Debit Card
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input type="checkbox" name="accepted_payment_methods[]" class="form-check-input" 
                                       id="methodOnline" value="online" {{ in_array('online', $acceptedMethods) ? 'checked' : '' }}>
                                <label class="form-check-label" for="methodOnline">
                                    <i class="fas fa-globe"></i> Online Payment
                                </label>
                            </div>

                            <div class="form-check mb-2">
                                <input type="checkbox" name="accepted_payment_methods[]" class="form-check-input" 
                                       id="methodOther" value="other" {{ in_array('other', $acceptedMethods) ? 'checked' : '' }}>
                                <label class="form-check-label" for="methodOther">
                                    <i class="fas fa-ellipsis-h"></i> Other
                                </label>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h6 class="mb-3 text-muted">Payment Receipt</h6>

                    <div class="mb-3">
                        <label class="form-label">Receipt Format</label>
                        <select name="payment_receipt_format" class="form-select" required>
                            <option value="text" {{ ($settings['payment_receipt_format'] ?? 'text') === 'text' ? 'selected' : '' }}>
                                Text Format
                            </option>
                            <option value="pdf" {{ ($settings['payment_receipt_format'] ?? 'text') === 'pdf' ? 'selected' : '' }}>
                                PDF Format
                            </option>
                        </select>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="auto_send_payment_receipt" class="form-check-input" 
                               id="autoSendReceipt" value="1" 
                               {{ ($settings['auto_send_payment_receipt'] ?? 0) ? 'checked' : '' }}>
                        <label class="form-check-label" for="autoSendReceipt">
                            Automatically send receipt via email after payment
                        </label>
                    </div>

                    <hr>
                    <h6 class="mb-3 text-muted">Payment Restrictions</h6>

                    <div class="mb-3">
                        <label class="form-label">Minimum Payment Amount</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="minimum_payment_amount" class="form-control" step="0.01"
                                   value="{{ $settings['minimum_payment_amount'] ?? '0.01' }}" required min="0.01">
                        </div>
                        <small class="text-muted">Minimum amount that can be recorded as a payment</small>
                    </div>

                    <hr>
                    <h6 class="mb-3 text-muted">Refund Policy</h6>

                    <div class="mb-3">
                        <label class="form-label">Refund Policy Text</label>
                        <textarea name="refund_policy" class="form-control" rows="4" placeholder="Enter your refund policy">{{ $settings['refund_policy'] ?? '' }}</textarea>
                        <small class="text-muted">This text will be displayed to customers</small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Payment Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
