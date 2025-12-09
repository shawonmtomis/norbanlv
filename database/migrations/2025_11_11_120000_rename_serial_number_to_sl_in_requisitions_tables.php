<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Knit table: add sl, copy data, drop serial_number
        if (Schema::hasTable('knit_yarn_requisitions')) {
            Schema::table('knit_yarn_requisitions', function (Blueprint $table) {
                if (!Schema::hasColumn('knit_yarn_requisitions', 'sl')) {
                    $table->unsignedBigInteger('sl')->nullable()->after('id');
                }
            });
            // Copy values if old column exists
            if (Schema::hasColumn('knit_yarn_requisitions', 'serial_number')) {
                DB::table('knit_yarn_requisitions')->whereNotNull('serial_number')->update([
                    'sl' => DB::raw('serial_number')
                ]);
                Schema::table('knit_yarn_requisitions', function (Blueprint $table) {
                    $table->dropColumn('serial_number');
                });
            }
        }

        // Woven table: add sl, copy data, drop serial_number
        if (Schema::hasTable('woven_fabric_requisitions')) {
            Schema::table('woven_fabric_requisitions', function (Blueprint $table) {
                if (!Schema::hasColumn('woven_fabric_requisitions', 'sl')) {
                    $table->unsignedBigInteger('sl')->nullable()->after('id');
                }
            });
            if (Schema::hasColumn('woven_fabric_requisitions', 'serial_number')) {
                DB::table('woven_fabric_requisitions')->whereNotNull('serial_number')->update([
                    'sl' => DB::raw('serial_number')
                ]);
                Schema::table('woven_fabric_requisitions', function (Blueprint $table) {
                    $table->dropColumn('serial_number');
                });
            }
        }
    }

    public function down(): void
    {
        // Reverse: add serial_number, copy from sl, drop sl
        if (Schema::hasTable('knit_yarn_requisitions')) {
            Schema::table('knit_yarn_requisitions', function (Blueprint $table) {
                if (!Schema::hasColumn('knit_yarn_requisitions', 'serial_number')) {
                    $table->unsignedBigInteger('serial_number')->nullable()->after('id');
                }
            });
            if (Schema::hasColumn('knit_yarn_requisitions', 'sl')) {
                DB::table('knit_yarn_requisitions')->whereNotNull('sl')->update([
                    'serial_number' => DB::raw('sl')
                ]);
                Schema::table('knit_yarn_requisitions', function (Blueprint $table) {
                    $table->dropColumn('sl');
                });
            }
        }

        if (Schema::hasTable('woven_fabric_requisitions')) {
            Schema::table('woven_fabric_requisitions', function (Blueprint $table) {
                if (!Schema::hasColumn('woven_fabric_requisitions', 'serial_number')) {
                    $table->unsignedBigInteger('serial_number')->nullable()->after('id');
                }
            });
            if (Schema::hasColumn('woven_fabric_requisitions', 'sl')) {
                DB::table('woven_fabric_requisitions')->whereNotNull('sl')->update([
                    'serial_number' => DB::raw('sl')
                ]);
                Schema::table('woven_fabric_requisitions', function (Blueprint $table) {
                    $table->dropColumn('sl');
                });
            }
        }
    }
};
