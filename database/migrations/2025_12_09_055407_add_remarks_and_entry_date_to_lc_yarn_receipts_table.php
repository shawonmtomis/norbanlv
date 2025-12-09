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
        Schema::table('lc_yarn_receipts', function (Blueprint $table) {
            $table->date('entry_date')->nullable()->after('received_date');
            $table->text('remarks')->nullable()->after('entry_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lc_yarn_receipts', function (Blueprint $table) {
            $table->dropColumn(['entry_date', 'remarks']);
        });
    }
};
