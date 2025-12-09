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
        Schema::table('knit_yarn_requisitions', function (Blueprint $table) {
            $table->unsignedBigInteger('serial_number')->nullable()->after('id');
        });
        
        Schema::table('woven_fabric_requisitions', function (Blueprint $table) {
            $table->unsignedBigInteger('serial_number')->nullable()->after('id');
        });
        
        // Backfill serial numbers for existing records
        $knitReqs = \App\Models\Requisitions\KnitYarnRequisition::orderBy('created_at')->get();
        $serial = 1;
        foreach ($knitReqs as $req) {
            $req->update(['serial_number' => $serial++]);
        }
        
        $wovenReqs = \App\Models\Requisitions\WovenFabricRequisition::orderBy('created_at')->get();
        $serial = 1;
        foreach ($wovenReqs as $req) {
            $req->update(['serial_number' => $serial++]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('knit_yarn_requisitions', function (Blueprint $table) {
            $table->dropColumn('serial_number');
        });
        
        Schema::table('woven_fabric_requisitions', function (Blueprint $table) {
            $table->dropColumn('serial_number');
        });
    }
};
