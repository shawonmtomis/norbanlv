<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('accessories_requisitions', function (Blueprint $table) {
            $table->id();
            $table->integer('factory_id');
            $table->integer('buyer_id');
            $table->integer('brand_id');
            $table->integer('season_id');
            $table->string('style');
            $table->string('job_no');
            $table->integer('fabrication');
            $table->date('order_booking_date');
            $table->date('delivery_date');
            $table->string('image')->nullable();
            $table->decimal('ticket_qty', 12, 2)->nullable();
            $table->decimal('pac', 12, 2)->nullable();
            $table->decimal('order_qty', 12, 2)->nullable();
            $table->decimal('extra_purchase_percentage', 5, 2)->nullable();
            $table->decimal('order_qty_with_percentage', 12, 2)->nullable();
            $table->decimal('garment_fob_price', 12, 2)->nullable();
            $table->decimal('total_garment_value', 12, 2)->nullable();
            $table->integer('accessories_item');
            $table->integer('accessories_name_id');
            $table->integer('supplier_id');
            $table->string('buyer_nominated')->nullable();
            $table->decimal('cost_per_pcs', 12, 2)->nullable();
            $table->decimal('cost_per_dzn', 12, 2)->nullable();
            $table->decimal('acc_value', 12, 2)->nullable();
            $table->decimal('accessories_cost_percentage', 5, 2)->nullable();
            $table->decimal('accessories_rate', 12, 2)->nullable();
            $table->integer('unit_id');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accessories_requisitions');
    }
};
