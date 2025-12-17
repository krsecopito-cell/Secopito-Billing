@extends('layouts.app')

@section('title', 'Admin Settings')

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
                <h5 class="mb-0"><i class="fas fa-sliders-h"></i> General Settings</h5>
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

                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h6 class="mb-3 text-muted">Invoice Numbering</h6>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Invoice Prefix</label>
                            <input type="text" name="invoice_prefix" class="form-control" 
                                   value="{{ $settings['invoice_prefix'] ?? 'INV' }}" required>
                            <small class="text-muted">e.g., INV, BILL, OR</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Next Invoice Number</label>
                            <input type="number" name="invoice_next_number" class="form-control" 
                                   value="{{ $settings['invoice_next_number'] ?? '1000' }}" required min="1">
                            <small class="text-muted">Starting number for invoices</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Invoice Number Format</label>
                        <select name="invoice_number_format" class="form-select" required>
                            <option value="PREFIX-YYYY-NUMBER" {{ ($settings['invoice_number_format'] ?? '') === 'PREFIX-YYYY-NUMBER' ? 'selected' : '' }}>
                                PREFIX-YYYY-NUMBER (INV-2025-1001)
                            </option>
                            <option value="PREFIX-NUMBER" {{ ($settings['invoice_number_format'] ?? '') === 'PREFIX-NUMBER' ? 'selected' : '' }}>
                                PREFIX-NUMBER (INV-1001)
                            </option>
                            <option value="YYYY-NUMBER" {{ ($settings['invoice_number_format'] ?? '') === 'YYYY-NUMBER' ? 'selected' : '' }}>
                                YYYY-NUMBER (2025-1001)
                            </option>
                        </select>
                    </div>

                    <hr>
                    <h6 class="mb-3 text-muted">Company Information</h6>

                    <div class="mb-3">
                        <label class="form-label">Company Name</label>
                        <input type="text" name="company_name" class="form-control" 
                               value="{{ $settings['company_name'] ?? '' }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Company Address</label>
                        <textarea name="company_address" class="form-control" rows="2">{{ $settings['company_address'] ?? '' }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="company_phone" class="form-control" 
                                   value="{{ $settings['company_phone'] ?? '' }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="company_email" class="form-control" 
                                   value="{{ $settings['company_email'] ?? '' }}">
                        </div>
                    </div>

                    <hr>
                    <h6 class="mb-3 text-muted">Payment Terms & Fees</h6>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Default Payment Terms (Days)</label>
                            <input type="number" name="default_payment_terms" class="form-control" 
                                   value="{{ $settings['default_payment_terms'] ?? '30' }}" required min="0" max="365">
                            <small class="text-muted">Number of days customers have to pay</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Payment Reminder (Days Before Due)</label>
                            <input type="number" name="reminder_days_before_due" class="form-control" 
                                   value="{{ $settings['reminder_days_before_due'] ?? '3' }}" required min="0" max="30">
                            <small class="text-muted">Send reminder X days before due date</small>
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="late_payment_fee_enabled" class="form-check-input" 
                               id="latePaymentFee" value="1" 
                               {{ ($settings['late_payment_fee_enabled'] ?? 0) ? 'checked' : '' }}>
                        <label class="form-check-label" for="latePaymentFee">
                            Enable Late Payment Fee
                        </label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Late Payment Fee Percentage</label>
                        <div class="input-group">
                            <input type="number" name="late_payment_fee_percentage" class="form-control" 
                                   step="0.01" value="{{ $settings['late_payment_fee_percentage'] ?? '0' }}" min="0" max="100">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
