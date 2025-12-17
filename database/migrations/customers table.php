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
Schema::create('customers', function (Blueprint $table) {
$table->id(); // CustomerID
$table->string('name');
$table->string('contact_info');
$table->string('address');
$table->string('account_number');
$table->timestamps();
});