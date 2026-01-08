<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_master', function (Blueprint $table) {
            $table->id();

            // 01. Style Detail
            $table->string('serial_no')->nullable();
            $table->string('factory')->nullable();
            $table->string('buyer')->nullable();
            $table->string('brand')->nullable();
            $table->string('class')->nullable();
            $table->string('order_type')->nullable();
            $table->date('tp_rcvd_date')->nullable();
            $table->string('artwork')->nullable(); // store path/url
            $table->string('item')->nullable();
            $table->decimal('smv', 8, 2)->nullable();
            $table->string('season_quarter')->nullable();
            $table->string('style_number_name')->nullable();
            $table->string('job_no')->nullable();
            $table->date('last_update_date')->nullable();

            // 02. PO Detail
            $table->string('commercial_contract_number')->nullable();
            $table->string('po_number')->nullable();
            $table->string('shipment_id_number')->nullable();
            $table->string('colors')->nullable();

            // 03. Order Qty
            $table->integer('quantity_ticket')->nullable();
            $table->integer('pac')->nullable();
            $table->integer('quantity_pcs')->nullable(); // live: quantity_ticket * pac

            // 04. Delay Summary
            $table->text('delay_planning_inspection')->nullable();
            $table->date('delay_rfi_proposed')->nullable();
            $table->date('delay_ldd_proposed')->nullable();
            $table->text('buyers_feedback_on_delay')->nullable();
            $table->date('reprint_date')->nullable();
            $table->date('reprint_ldd_etd')->nullable();
            $table->date('reprint_rfi_sd')->nullable(); // live: reprint_ldd_etd - 10
            $table->integer('reprint_days_left')->nullable(); // live: reprint_rfi_sd - today
            $table->string('reprint_shipment_mode')->nullable();
            $table->decimal('discount_penalty_percent', 8, 2)->nullable();
            $table->decimal('discount_value', 14, 2)->nullable(); // live: fob_value * discount%

            // 05. Shipment Date
            $table->date('po_wise_ldd_etd')->nullable();
            $table->date('po_wise_rfi_sd')->nullable(); // live: po_wise_ldd_etd - 10
            $table->integer('days_left_in_hand')->nullable(); // live: po_wise_rfi_sd - today
            $table->string('shipment_mode')->nullable();
            $table->date('shipout_date')->nullable();
            $table->string('shipout_condition')->nullable();
            $table->string('shipment_status')->nullable();

            // 06. Styling Detail
            $table->text('style_description')->nullable();
            $table->string('emballishments')->nullable();
            $table->string('zipper')->nullable();
            $table->string('button')->nullable();
            $table->string('woven_trim')->nullable();
            $table->string('import_item')->nullable();
            $table->string('fabric_type')->nullable();

            // 07. Fabric Details
            $table->integer('gsm')->nullable();
            $table->string('composition')->nullable();
            $table->text('fabric_details')->nullable(); // Calculated field: fabric_type, gsm GSM, composition, fabric_finish_type
            $table->text('fabric_description')->nullable();
            $table->string('dye_type_solid_or_yd')->nullable();
            $table->string('fabric_finish_type')->nullable();
            $table->string('aop')->nullable();
            $table->string('wash_info_at_garmenting')->nullable();
            $table->string('sustainability')->nullable();

            // 08. Marketing Lead Time
            $table->date('nego_order_confm_date')->nullable();
            $table->integer('yarn_lead_time_days')->nullable();
            $table->date('yarn_inhouse_req')->nullable(); // live: nego + yarn_lead_time
            $table->integer('textile_lead_time_days')->nullable();
            $table->date('fab_inhouse_req')->nullable(); // live: yarn_inhouse_req + textile_lead_time
            $table->integer('print_embr_time_days')->nullable();
            $table->integer('garment_lead_time_days')->nullable();
            $table->integer('add_ldd_rfi_time_days')->nullable();
            $table->integer('total_lead_time_days')->nullable(); // live sum
            $table->date('proposed_ldd_etd')->nullable(); // live: nego + total_lead
            $table->date('actual_order_confirm_date')->nullable();
            $table->integer('actual_leadtime_vs_confirm')->nullable(); // live: po_wise_rfi_sd - actual_confirm
            $table->date('po_need_date_vs_act_rfi')->nullable(); // live: po_wise_rfi_sd - total_lead_time
            $table->date('actual_po_issue_date')->nullable();
            $table->integer('act_leadtime_vs_po')->nullable(); // live: po_wise_rfi_sd - actual_po_issue

            // 09. Price and Purchase %
            $table->decimal('fob', 12, 2)->nullable();
            $table->decimal('fob_value', 14, 2)->nullable(); // live: fob * quantity_ticket
            $table->string('price_status')->nullable();
            $table->decimal('retail_price', 14, 2)->nullable();
            $table->decimal('avg_yarn_price_per_kg', 14, 2)->nullable();
            $table->decimal('yarn_value_as_per_requirement', 14, 2)->nullable(); // live: avg_yarn * total_yarn_requirement
            $table->decimal('yarn_value_percent', 8, 2)->nullable(); // live: yarn_value / fob_value * 100
            $table->decimal('yarn_purchase_balance_value', 14, 2)->nullable(); // live: avg_yarn * yarn_purchase_balance_kg
            $table->decimal('trims_cost_per_pc', 14, 2)->nullable();
            $table->decimal('trims_value', 14, 2)->nullable(); // live: trims_cost * quantity_pcs
            $table->decimal('trims_value_percent', 8, 2)->nullable(); // live: trims_value / fob_value * 100
            $table->string('short_order_status')->nullable();

            // 10. Yarn Status
            $table->string('yarn_count_yarn_composition')->nullable();
            $table->decimal('gross_consump_kg_doz', 12, 4)->nullable();
            $table->decimal('knitting_dyeing_process_loss_percent', 8, 2)->nullable();
            $table->decimal('cutting_percent', 8, 2)->nullable();
            $table->integer('cutting_req_quantity_pcs')->nullable(); // live: qty_pcs + qty_pcs*cutting%
            $table->decimal('total_yarn_requirement_kg', 14, 4)->nullable(); // live: ((gross + loss)*cutting_req)/12
            $table->decimal('yarn_purchased_quantity_kg', 14, 4)->nullable();
            $table->decimal('yarn_purchase_balance_kg', 14, 4)->nullable(); // live: purchased - required
            $table->string('yarn_mill_name')->nullable();
            $table->date('yarn_booking_date')->nullable();
            $table->string('yarn_status')->nullable();

            // 11. Fabric Status
            $table->date('woven_fab_booking_date')->nullable();
            $table->string('woven_fabric_mill_name')->nullable();
            $table->date('woven_inhouse_plan_date')->nullable();
            $table->date('woven_inhouse_actual_date')->nullable();
            $table->date('fabric_booking_date')->nullable();
            $table->string('fabric_status')->nullable();
            $table->date('fabric_closing_plan_date')->nullable();
            $table->integer('fabric_delay_from_pcd_days')->nullable(); // live: pcd - fabric_closing_plan_date

            // 12. Trims Status
            $table->date('trims_booking_date')->nullable();
            $table->string('trims_status')->nullable();

            // 13. Sample Status
            $table->date('base_hanger_submit_date')->nullable();
            $table->date('nis_submit_date')->nullable();
            $table->date('base_hanger_test_date')->nullable();
            $table->date('base_hanger_approv_date')->nullable();
            $table->string('base_hanger_status')->nullable();
            $table->date('first_sample_submit_date')->nullable();
            $table->date('first_sample_comnts_date')->nullable();
            $table->string('proto_status')->nullable();
            $table->date('print_embr_soff_submit_date')->nullable();
            $table->date('print_embr_soff_comets_date')->nullable();
            $table->string('print_embr_soff_status')->nullable();
            $table->date('black_ss_fit_submit_date')->nullable();
            $table->date('black_ss_fit_approv_date')->nullable();
            $table->string('black_ss_fit_status')->nullable();
            $table->string('test_sample_status')->nullable();
            $table->date('gss_pp_submit_date')->nullable();
            $table->date('gss_pp_comments_date')->nullable();
            $table->string('gss_pp_status')->nullable();
            $table->date('photo_press_send_date')->nullable();
            $table->date('shipping_sample_send_date')->nullable();
            $table->string('ffp_status')->nullable();
            $table->date('ffp_date')->nullable();

            // 14. Production File Status
            $table->date('prod_file_target')->nullable(); // live: po_wise_rfi_sd - 35
            $table->date('prod_file_handover_date')->nullable();
            $table->string('prod_file_status')->nullable();

            // 15. Bulk Hanger Status
            $table->date('bulk_hangr_submit_date')->nullable();
            $table->date('bulk_hangr_approv_date')->nullable();
            $table->string('bulk_hangr_status')->nullable();

            // 16. Production Status
            $table->date('pcd')->nullable();
            $table->date('psd')->nullable();
            $table->date('ped')->nullable();
            $table->string('garment_production_status')->nullable();
            $table->date('rfi_plan_date')->nullable();
            $table->integer('rfi_diff_in_plan')->nullable(); // live: po_wise_rfi_sd - rfi_plan_date
            $table->text('rfi_plan_remarks')->nullable();
            $table->integer('shipout_quantity_ticket')->nullable();
            $table->integer('shipout_quantity_pcs')->nullable();
            $table->integer('short_excess_ticket')->nullable(); // live: shipout_ticket - quantity_ticket

            // 17. Shipment Status
            $table->integer('short_excess_pcs')->nullable(); // live: shipout_pcs - quantity_pcs
            $table->decimal('shipout_value_usd', 14, 2)->nullable(); // live: shipout_ticket * fob
            $table->decimal('final_discount_penalty_percent', 8, 2)->nullable();
            $table->decimal('discounted_fob_price', 14, 2)->nullable(); // live: fob - (fob*discount%)
            $table->decimal('discounted_shipout_value', 14, 2)->nullable(); // live: discounted_fob_price * shipout_ticket
            $table->decimal('total_discounted_value', 14, 2)->nullable(); // live: discounted_shipout_value - shipout_value_usd
            $table->decimal('short_excess_ship_value', 14, 2)->nullable(); // live: short_excess_ticket * fob
            $table->text('reason_of_discount_penalty')->nullable();
            $table->string('shipout_commercial_contract_number')->nullable();
            $table->string('shipment_invoice_number')->nullable();
            $table->date('eta_date')->nullable();
            $table->date('payment_rcvd_date')->nullable();
            $table->string('payment_rcvd_status')->nullable();

            // 18. Merchandising Team
            $table->string('marketing_merchandiser')->nullable();
            $table->string('production_merchandiser')->nullable();
            $table->string('buyer_merchandiser')->nullable();
            $table->text('remarks')->nullable();

            // audit
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            // indexes
            $table->index('serial_no');
            $table->index('po_number');
            $table->index('buyer');
            $table->index('factory');
            $table->index('po_wise_ldd_etd');
            $table->index('shipment_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_master');
    }
};
