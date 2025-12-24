<?php

namespace App\Services\OrderSummary;

use Carbon\Carbon;

class FormulaEngine
{
    public function apply(array $row): array
    {
        $today = Carbon::today();

        if ($this->has($row, 'quantity_ticket') && $this->has($row, 'pac')) {
            $row['quantity_pcs'] = (int)$row['quantity_ticket'] * (int)$row['pac'];
        }

        if ($this->hasDate($row, 'po_wise_ldd_etd')) {
            $row['po_wise_rfi_sd'] = Carbon::parse($row['po_wise_ldd_etd'])->subDays(10)->toDateString();
        }

        if ($this->hasDate($row, 'po_wise_rfi_sd')) {
            $row['days_left_in_hand'] = $today->diffInDays(Carbon::parse($row['po_wise_rfi_sd']), false);
        }

        if ($this->hasDate($row, 'reprint_ldd_etd')) {
            $row['reprint_rfi_sd'] = Carbon::parse($row['reprint_ldd_etd'])->subDays(10)->toDateString();
        }
        if ($this->hasDate($row, 'reprint_rfi_sd')) {
            $row['reprint_days_left'] = $today->diffInDays(Carbon::parse($row['reprint_rfi_sd']), false);
        }

        if ($this->hasDate($row, 'nego_order_confm_date') && $this->has($row, 'yarn_lead_time_days')) {
            $row['yarn_inhouse_req'] = Carbon::parse($row['nego_order_confm_date'])
                ->addDays((int)$row['yarn_lead_time_days'])
                ->toDateString();
        }

        if ($this->hasDate($row, 'yarn_inhouse_req') && $this->has($row, 'textile_lead_time_days')) {
            $row['fab_inhouse_req'] = Carbon::parse($row['yarn_inhouse_req'])
                ->addDays((int)$row['textile_lead_time_days'])
                ->toDateString();
        }

        $leadParts = ['yarn_lead_time_days', 'textile_lead_time_days', 'print_embr_time_days', 'garment_lead_time_days', 'add_ldd_rfi_time_days'];
        $sum = 0;
        $hasAny = false;
        foreach ($leadParts as $k) {
            if ($this->has($row, $k)) {
                $sum += (int)$row[$k];
                $hasAny = true;
            }
        }
        if ($hasAny) {
            $row['total_lead_time_days'] = $sum;
        }

        if ($this->hasDate($row, 'nego_order_confm_date') && $this->has($row, 'total_lead_time_days')) {
            $row['proposed_ldd_etd'] = Carbon::parse($row['nego_order_confm_date'])
                ->addDays((int)$row['total_lead_time_days'])
                ->toDateString();
        }


        // Actual Leadtime Vs Confirm (Days) = PO wise RFI/SD - Actual Order Confirm Date
        if ($this->hasDate($row, 'po_wise_rfi_sd') && $this->hasDate($row, 'actual_order_confirm_date')) {
            $row['actual_leadtime_vs_confirm'] = $today->diffInDays(Carbon::parse($row['actual_order_confirm_date']), false);
            // above uses today diff; correct it to rfi - actual confirm:
            $row['actual_leadtime_vs_confirm'] = Carbon::parse($row['po_wise_rfi_sd'])
                ->diffInDays(Carbon::parse($row['actual_order_confirm_date']), false);
        }

        // PO Need Date vs Act RFI = PO wise RFI/SD - Total Lead Time (Days)
        if ($this->hasDate($row, 'po_wise_rfi_sd') && $this->has($row, 'total_lead_time_days')) {
            $row['po_need_date_vs_act_rfi'] = Carbon::parse($row['po_wise_rfi_sd'])
                ->subDays((int)$row['total_lead_time_days'])
                ->toDateString();
        }

        // Act. Leadtime vs PO (Days) = PO wise RFI/SD - Actual PO Issue Date
        if ($this->hasDate($row, 'po_wise_rfi_sd') && $this->hasDate($row, 'actual_po_issue_date')) {
            $row['act_leadtime_vs_po'] = Carbon::parse($row['po_wise_rfi_sd'])
                ->diffInDays(Carbon::parse($row['actual_po_issue_date']), false);
        }

        if ($this->has($row, 'fob') && $this->has($row, 'quantity_pcs')) {
            $row['fob_value'] = round(((float)$row['fob']) * ((int)$row['quantity_pcs']), 2);
        }

        if ($this->has($row, 'fob_value') && $this->has($row, 'discount_penalty_percent')) {
            $row['discount_value'] = round(((float)$row['fob_value']) * ((float)$row['discount_penalty_percent'] / 100), 2);
        }

        if ($this->hasDate($row, 'po_wise_rfi_sd')) {
            $row['prod_file_target'] = Carbon::parse($row['po_wise_rfi_sd'])->subDays(35)->toDateString();
        }

        if ($this->hasDate($row, 'po_wise_rfi_sd') && $this->hasDate($row, 'rfi_plan_date')) {
            $row['rfi_diff_in_plan'] = Carbon::parse($row['po_wise_rfi_sd'])
                ->diffInDays(Carbon::parse($row['rfi_plan_date']), false);
        }

        if ($this->has($row, 'shipout_quantity_ticket') && $this->has($row, 'quantity_ticket')) {
            $row['short_excess_ticket'] = (int)$row['shipout_quantity_ticket'] - (int)$row['quantity_ticket'];
        }

        if ($this->has($row, 'shipout_quantity_ticket') && $this->has($row, 'fob')) {
            $row['shipout_value_usd'] = round(((int)$row['shipout_quantity_ticket']) * ((float)$row['fob']), 2);
        }

        if ($this->has($row, 'fob') && $this->has($row, 'final_discount_penalty_percent')) {
            $row['discounted_fob_price'] = round(
                ((float)$row['fob']) - (((float)$row['fob']) * ((float)$row['final_discount_penalty_percent'] / 100)),
                2
            );
        }

        if ($this->has($row, 'discounted_fob_price') && $this->has($row, 'shipout_quantity_ticket')) {
            $row['discounted_shipout_value'] = round(((float)$row['discounted_fob_price']) * ((int)$row['shipout_quantity_ticket']), 2);
        }

        if ($this->has($row, 'discounted_shipout_value') && $this->has($row, 'shipout_value_usd')) {
            $row['total_discounted_value'] = round(((float)$row['discounted_shipout_value']) - ((float)$row['shipout_value_usd']), 2);
        }



        
        // ===== Additional Calculations (Create Blade Live + Store) =====

        // 1) Trims Value = Trims Cost/PC * Quantity (PCS)
        if ($this->has($row, 'trims_cost_per_pc') && $this->has($row, 'quantity_pcs')) {
            $row['trims_value'] = round(((float)$row['trims_cost_per_pc'] * (float)$row['quantity_pcs']), 2);
        }

        // 2) Trims Value % = (Trims Value / FOB Value) * 100
        if ($this->has($row, 'trims_value') && $this->has($row, 'fob_value') && (float)$row['fob_value'] != 0) {
            $row['trims_value_percent'] = round((((float)$row['trims_value'] / (float)$row['fob_value']) * 100), 2);
        }

        // 3) Yarn Purchase Balance Value = Avg Yarn Price/KG * Yarn Purchase Balance (KG)
        if ($this->has($row, 'avg_yarn_price_per_kg') && $this->has($row, 'yarn_purchase_balance_kg')) {
            $row['yarn_purchase_balance_value'] = round(((float)$row['avg_yarn_price_per_kg'] * (float)$row['yarn_purchase_balance_kg']), 2);
        }

        // 4) Yarn Value % = (Yarn Value As Per Requirement / FOB Value) * 100
        if ($this->has($row, 'yarn_value_as_per_requirement') && $this->has($row, 'fob_value') && (float)$row['fob_value'] != 0) {
            $row['yarn_value_percent'] = round((((float)$row['yarn_value_as_per_requirement'] / (float)$row['fob_value']) * 100), 2);
        }

        // 5) Yarn Value As Per Requirement = Avg Yarn Price/KG * Total Yarn Requirement (KG)
        if ($this->has($row, 'avg_yarn_price_per_kg') && $this->has($row, 'total_yarn_requirement_kg')) {
            $row['yarn_value_as_per_requirement'] = round(((float)$row['avg_yarn_price_per_kg'] * (float)$row['total_yarn_requirement_kg']), 2);
        }

        // 6) Cutting Req. Quantity (PCS) = (Quantity (PCS) * Cutting %) / 100
        if ($this->has($row, 'quantity_pcs') && $this->has($row, 'cutting_percent')) {
            $row['cutting_req_quantity_pcs'] = round((((float)$row['quantity_pcs'] * (float)$row['cutting_percent']) / 100), 2);
        }

        // 7) Total Yarn Requirement (KG)
        // = ((Gross Consump. + (Gross Consump. * Process Loss%)) * Cutting Req Qty PCS) / 12
        if ($this->has($row, 'gross_consump_kg_doz') &&
            $this->has($row, 'knitting_dyeing_process_loss_percent') &&
            $this->has($row, 'cutting_req_quantity_pcs')) {

            $gross = (float)$row['gross_consump_kg_doz'];
            $lossP = (float)$row['knitting_dyeing_process_loss_percent'] / 100;

            $row['total_yarn_requirement_kg'] = round((($gross + ($gross * $lossP)) * (float)$row['cutting_req_quantity_pcs']) / 12, 2);
        }

        // 8) Yarn Purchase Balance (KG) = Yarn Purchased Qty (KG) - Total Yarn Requirement (KG)
        if ($this->has($row, 'yarn_purchased_quantity_kg') && $this->has($row, 'total_yarn_requirement_kg')) {
            $row['yarn_purchase_balance_kg'] = round(((float)$row['yarn_purchased_quantity_kg'] - (float)$row['total_yarn_requirement_kg']), 2);
        }

        // 9) Fabric Delay From PCD (Days) = PCD diff Fabric Closing Plan Date (can be negative)
        if ($this->hasDate($row, 'pcd') && $this->hasDate($row, 'fabric_closing_plan_date')) {
            try {
                $pcd = Carbon::parse($row['pcd']);
                $closing = Carbon::parse($row['fabric_closing_plan_date']);
                $row['fabric_delay_from_pcd_days'] = $pcd->diffInDays($closing, false);
            } catch (\Exception $e) {
                $row['fabric_delay_from_pcd_days'] = 0;
            }
        }

        // 10) RFI Diff. In Plan = RFI Plan Date diff PO wise RFI/SD (can be negative)
        if ($this->hasDate($row, 'po_wise_rfi_sd') && $this->hasDate($row, 'rfi_plan_date')) {
            try {
                $rfi_sd = Carbon::parse($row['po_wise_rfi_sd']);
                $rfi_plan = Carbon::parse($row['rfi_plan_date']);
                $row['rfi_diff_in_plan'] = $rfi_plan->diffInDays($rfi_sd, false);
            } catch (\Exception $e) {
                $row['rfi_diff_in_plan'] = 0;
            }
        }

        // 11) Short/Excess (Ticket) = Quantity (Ticket) - Shipout Quantity (Ticket)
        if ($this->has($row, 'quantity_ticket') && ($this->has($row, 'shipout_quantity_ticket') || $this->has($row, 'shipout_ticket'))) {
            $shipT = $this->has($row, 'shipout_quantity_ticket') ? (float)$row['shipout_quantity_ticket'] : (float)$row['shipout_ticket'];
            $row['short_excess_ticket'] = (float)$row['quantity_ticket'] - $shipT;
        }

        // 12) Short/Excess (PCS) = Quantity (PCS) - Shipout Quantity (PCS)
        if ($this->has($row, 'quantity_pcs') && ($this->has($row, 'shipout_quantity_pcs') || $this->has($row, 'shipout_pcs'))) {
            $shipP = $this->has($row, 'shipout_quantity_pcs') ? (float)$row['shipout_quantity_pcs'] : (float)$row['shipout_pcs'];
            $row['short_excess_pcs'] = (float)$row['quantity_pcs'] - $shipP;
        }

        // 13) Shipout Value (USD) = Shipout Quantity (Ticket) * FOB
        if (($this->has($row, 'shipout_quantity_ticket') || $this->has($row, 'shipout_ticket')) && $this->has($row, 'fob')) {
            $shipT = $this->has($row, 'shipout_quantity_ticket') ? (float)$row['shipout_quantity_ticket'] : (float)$row['shipout_ticket'];
            $row['shipout_value_usd'] = round(($shipT * (float)$row['fob']), 2);
        }

        // 14) Discounted FOB Price = FOB - (FOB * Discount%)
        // Accepts either 'final_discount_penalty_percent' or 'discount_penalty_percent'
        if ($this->has($row, 'fob') && ($this->has($row, 'final_discount_penalty_percent') || $this->has($row, 'discount_penalty_percent'))) {
            $fob = (float)$row['fob'];
            $p = $this->has($row, 'final_discount_penalty_percent') ? (float)$row['final_discount_penalty_percent'] : (float)$row['discount_penalty_percent'];
            $disc = $p / 100;
            $row['discounted_fob_price'] = round(($fob - ($fob * $disc)), 2);
        }

        // 15) Discounted Shipout Value = Discounted FOB Price * Shipout Quantity (Ticket)
        if ($this->has($row, 'discounted_fob_price') && ($this->has($row, 'shipout_quantity_ticket') || $this->has($row, 'shipout_ticket'))) {
            $shipT = $this->has($row, 'shipout_quantity_ticket') ? (float)$row['shipout_quantity_ticket'] : (float)$row['shipout_ticket'];
            $row['discounted_shipout_value'] = round(((float)$row['discounted_fob_price'] * $shipT), 2);
        }

        // 16) Total Discounted Value = Discounted Shipout Value - Shipout Value (USD)
        if ($this->has($row, 'discounted_shipout_value') && $this->has($row, 'shipout_value_usd')) {
            $row['total_discounted_value'] = round(((float)$row['discounted_shipout_value'] - (float)$row['shipout_value_usd']), 2);
        }

        // 17) Short/Excess Ship Value = Short/Excess (Ticket) * FOB
        if ($this->has($row, 'short_excess_ticket') && $this->has($row, 'fob')) {
            $row['short_excess_ship_value'] = round(((float)$row['short_excess_ticket'] * (float)$row['fob']), 2);
        }

        return $row;
    }

    private function has(array $row, string $key): bool
    {
        return array_key_exists($key, $row) && $row[$key] !== null && $row[$key] !== '';
    }

    private function hasDate(array $row, string $key): bool
    {
        return $this->has($row, $key);
    }
}