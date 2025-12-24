<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('order_master', function (Blueprint $table) {
            if (!Schema::hasColumn('order_master', 'department')) {
                $table->string('department')->nullable()->after('buyer');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_master', function (Blueprint $table) {
            if (Schema::hasColumn('order_master', 'department')) {
                $table->dropColumn('department');
            }
        });
    }
};
