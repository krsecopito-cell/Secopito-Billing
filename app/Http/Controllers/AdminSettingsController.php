<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class AdminSettingsController extends Controller
{
    /**
     * Display admin settings page
     */
    public function index()
    {
        $this->authorize('viewAdmin');
        
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $this->authorize('editAdmin');
        
        $validated = $request->validate([
            'invoice_prefix' => 'required|string|max:10',
            'invoice_next_number' => 'required|integer|min:1',
            'invoice_number_format' => 'required|string|in:PREFIX-YYYY-NUMBER,PREFIX-NUMBER,YYYY-NUMBER',
            'default_payment_terms' => 'required|integer|min:0|max:365',
            'company_name' => 'required|string|max:255',
            'company_address' => 'nullable|string|max:255',
            'company_phone' => 'nullable|string|max:20',
            'company_email' => 'nullable|email',
            'late_payment_fee_enabled' => 'boolean',
            'late_payment_fee_percentage' => 'nullable|numeric|min:0|max:100',
            'reminder_days_before_due' => 'required|integer|min:0|max:30',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->route('admin.settings.index')
                        ->with('success', 'Settings updated successfully.');
    }

    /**
     * Display invoice template settings
     */
    public function templates()
    {
        $this->authorize('editAdmin');
        
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        return view('admin.settings.templates', compact('settings'));
    }

    /**
     * Update invoice template
     */
    public function updateTemplates(Request $request)
    {
        $this->authorize('editAdmin');
        
        $validated = $request->validate([
            'invoice_template_header' => 'nullable|string',
            'invoice_template_footer' => 'nullable|string',
            'invoice_show_tax' => 'boolean',
            'invoice_tax_rate' => 'nullable|numeric|min:0|max:100',
            'invoice_show_discount' => 'boolean',
            'invoice_terms_conditions' => 'nullable|string',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->route('admin.settings.templates')
                        ->with('success', 'Template settings updated successfully.');
    }

    /**
     * Display payment configuration
     */
    public function payment()
    {
        $this->authorize('editAdmin');
        
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        return view('admin.settings.payment', compact('settings'));
    }

    /**
     * Update payment settings
     */
    public function updatePayment(Request $request)
    {
        $this->authorize('editAdmin');
        
        $validated = $request->validate([
            'accepted_payment_methods' => 'required|array',
            'accepted_payment_methods.*' => 'in:cash,check,transfer,card,online,other',
            'payment_receipt_format' => 'required|in:text,pdf',
            'auto_send_payment_receipt' => 'boolean',
            'minimum_payment_amount' => 'required|numeric|min:0.01',
            'refund_policy' => 'nullable|string',
        ]);

        // Convert array to JSON
        if (isset($validated['accepted_payment_methods'])) {
            Setting::updateOrCreate(
                ['key' => 'accepted_payment_methods'],
                ['value' => json_encode($validated['accepted_payment_methods'])]
            );
            unset($validated['accepted_payment_methods']);
        }

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->route('admin.settings.payment')
                        ->with('success', 'Payment settings updated successfully.');
    }
}
