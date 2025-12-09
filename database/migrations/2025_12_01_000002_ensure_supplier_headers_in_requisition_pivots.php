<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('requisition_pivots')) return;
        if (!Schema::hasColumn('requisition_pivots', 'supplier_headers')) {
            Schema::table('requisition_pivots', function (Blueprint $table) {
                $table->json('supplier_headers')->nullable()->after('rows');
            });
        }
    }

    public function down()
    {
        if (!Schema::hasTable('requisition_pivots')) return;
        if (Schema::hasColumn('requisition_pivots', 'supplier_headers')) {
            Schema::table('requisition_pivots', function (Blueprint $table) {
                $table->dropColumn('supplier_headers');
            });
        }
    }
};
