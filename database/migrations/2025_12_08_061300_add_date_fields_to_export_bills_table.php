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
        Schema::table('export_bills', function (Blueprint $table) {
            $table->date('bl_awb_date')->nullable()->after('bl_awb');
            $table->date('shipping_bill_date')->nullable()->after('shipping_bill');
            $table->date('bank_bill_date')->nullable()->after('bank_bill');
            $table->date('master_lc_date')->nullable()->after('master_lc_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('export_bills', function (Blueprint $table) {
            $table->dropColumn(['bl_awb_date', 'shipping_bill_date', 'bank_bill_date', 'master_lc_date']);
        });
    }
};
