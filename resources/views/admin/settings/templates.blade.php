@extends('layouts.app')

@section('title', 'Invoice Templates')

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
                <h5 class="mb-0"><i class="fas fa-file-alt"></i> Invoice Template Settings</h5>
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

                <form action="{{ route('admin.settings.updateTemplates') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h6 class="mb-3 text-muted">Invoice Header</h6>
                    <div class="mb-3">
                        <label class="form-label">Header Content</label>
                        <textarea name="invoice_template_header" class="form-control" rows="3" placeholder="Enter header text or HTML">{{ $settings['invoice_template_header'] ?? '' }}</textarea>
                        <small class="text-muted">HTML supported. This appears at the top of invoices.</small>
                    </div>

                    <h6 class="mb-3 text-muted">Invoice Footer</h6>
                    <div class="mb-3">
                        <label class="form-label">Footer Content</label>
                        <textarea name="invoice_template_footer" class="form-control" rows="3" placeholder="Enter footer text or HTML">{{ $settings['invoice_template_footer'] ?? '' }}</textarea>
                        <small class="text-muted">HTML supported. This appears at the bottom of invoices.</small>
                    </div>

                    <hr>
                    <h6 class="mb-3 text-muted">Invoice Items</h6>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="invoice_show_tax" class="form-check-input" 
                               id="invoiceShowTax" value="1" 
                               {{ ($settings['invoice_show_tax'] ?? 0) ? 'checked' : '' }}>
                        <label class="form-check-label" for="invoiceShowTax">
                            Show Tax Line
                        </label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tax Rate (%)</label>
                        <input type="number" name="invoice_tax_rate" class="form-control" step="0.01"
                               value="{{ $settings['invoice_tax_rate'] ?? '0' }}" min="0" max="100">
                        <small class="text-muted">Default tax percentage for invoices</small>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="invoice_show_discount" class="form-check-input" 
                               id="invoiceShowDiscount" value="1" 
                               {{ ($settings['invoice_show_discount'] ?? 0) ? 'checked' : '' }}>
                        <label class="form-check-label" for="invoiceShowDiscount">
                            Show Discount Option
                        </label>
                    </div>

                    <hr>
                    <h6 class="mb-3 text-muted">Terms & Conditions</h6>

                    <div class="mb-3">
                        <label class="form-label">Terms & Conditions</label>
                        <textarea name="invoice_terms_conditions" class="form-control" rows="4" placeholder="Enter your standard terms and conditions">{{ $settings['invoice_terms_conditions'] ?? '' }}</textarea>
                        <small class="text-muted">This text will appear on all invoices</small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Template Settings
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
