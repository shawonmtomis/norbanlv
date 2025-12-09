<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('requisition_pivots', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('totals'); // pending|finalized|approved|rejected
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete()->after('status');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->text('approved_comment')->nullable()->after('approved_at');
            $table->foreignId('parent_id')->nullable()->constrained('requisition_pivots')->nullOnDelete()->after('approved_comment');
        });
    }

    public function down()
    {
        Schema::table('requisition_pivots', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn('approved_by');
            $table->dropColumn('approved_at');
            $table->dropColumn('approved_comment');
            $table->dropColumn('status');
            $table->dropForeign(['parent_id']);
            $table->dropColumn('parent_id');
        });
    }
};
