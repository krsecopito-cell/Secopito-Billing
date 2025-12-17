<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        \Illuminate\Support\Facades\DB::table('settings')->insert([
            ['key' => 'invoice_prefix', 'value' => 'INV'],
            ['key' => 'invoice_next_number', 'value' => '1000'],
            ['key' => 'invoice_number_format', 'value' => 'PREFIX-YYYY-NUMBER'],
            ['key' => 'default_payment_terms', 'value' => '30'],
            ['key' => 'company_name', 'value' => 'Your Company Name'],
            ['key' => 'company_address', 'value' => ''],
            ['key' => 'company_phone', 'value' => ''],
            ['key' => 'company_email', 'value' => ''],
            ['key' => 'late_payment_fee_enabled', 'value' => '0'],
            ['key' => 'late_payment_fee_percentage', 'value' => '0'],
            ['key' => 'reminder_days_before_due', 'value' => '3'],
            ['key' => 'invoice_template_header', 'value' => ''],
            ['key' => 'invoice_template_footer', 'value' => ''],
            ['key' => 'invoice_show_tax', 'value' => '0'],
            ['key' => 'invoice_tax_rate', 'value' => '0'],
            ['key' => 'invoice_show_discount', 'value' => '0'],
            ['key' => 'invoice_terms_conditions', 'value' => ''],
            ['key' => 'accepted_payment_methods', 'value' => '["cash","check","transfer","card","online"]'],
            ['key' => 'payment_receipt_format', 'value' => 'text'],
            ['key' => 'auto_send_payment_receipt', 'value' => '0'],
            ['key' => 'minimum_payment_amount', 'value' => '0.01'],
            ['key' => 'refund_policy', 'value' => ''],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
