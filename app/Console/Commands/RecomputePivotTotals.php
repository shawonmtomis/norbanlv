<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\RequisitionPivot;
use Illuminate\Support\Facades\DB;

class RecomputePivotTotals extends Command
{
    protected $signature = 'pivots:recompute-totals {--only-empty}';
    protected $description = 'Recompute total_fob and others for existing RequisitionPivot snapshots';

    public function handle()
    {
        $query = RequisitionPivot::query();
        if ($this->option('only-empty')) {
            $query->whereRaw("JSON_EXTRACT(totals, '$.total_fob') = 0");
        }
        $pivots = $query->get();
        $bar = $this->output->createProgressBar($pivots->count());
        $bar->start();
        foreach ($pivots as $pivot) {
            $filters = $pivot->filters ?? [];
            $buyerIds = (array) ($filters['buyer_id'] ?? []);
            $brandIds = (array) ($filters['brand_id'] ?? []);
            $styles = (array) ($filters['style'] ?? []);
            // compute total_fob from DB using filters
            $knitFobQuery = DB::table('knit_yarn_requisitions as k')->select(DB::raw('SUM(k.fob_value) as total_fob'));
            $wovenFobQuery = DB::table('woven_fabric_requisitions as w')->select(DB::raw('SUM(w.fob_value) as total_fob'));
            if (!empty($buyerIds)) { $knitFobQuery->whereIn('buyer_id', $buyerIds); $wovenFobQuery->whereIn('buyer_id', $buyerIds); }
            if (!empty($brandIds)) { $knitFobQuery->whereIn('brand_id', $brandIds); $wovenFobQuery->whereIn('brand_id', $brandIds); }
            if (!empty($styles)) { $knitFobQuery->whereIn('style', $styles); $wovenFobQuery->whereIn('style', $styles); }
            $knitFob = (float) ($knitFobQuery->first()->total_fob ?? 0);
            $wovenFob = (float) ($wovenFobQuery->first()->total_fob ?? 0);
            $computedTotalFob = $knitFob + $wovenFob;

            $yarnCost = 0; $wovenCost = 0;
            foreach (($pivot->rows['yarn'] ?? []) as $r) { $yarnCost += (float) ($r['row_value'] ?? 0); }
            foreach (($pivot->rows['woven'] ?? []) as $r) { $wovenCost += (float) ($r['row_value'] ?? 0); }

            $totals = $pivot->totals ?? [];
            $knitTotal = (float) ($totals['knit_total'] ?? 0);
            $dyeTotal = (float) ($totals['dye_total'] ?? 0);
            $accTotal = (float) ($totals['accessories_total'] ?? 0);
            $embTotal = (float) ($totals['embellishment_total'] ?? 0);

            // Convert per-component BDT values (if any) using dollar rate stored in pivot totals
            $dollarRate = (float) ($pivot->totals['dollar_rate'] ?? 0);
            if ($dollarRate > 0) {
                // If totals stored represent BDT values for knit/dye, they should be converted to USD when computing others
                // Here we assume stored totals.knit_total and dye_total are already in USD; keep them as-is unless totals["knit_cost_rows"] exist.
            }
            $others = max(0, $computedTotalFob - ($yarnCost + $wovenCost + $knitTotal + $dyeTotal + $accTotal + $embTotal));

            $pivot->totals = array_merge($pivot->totals ?? [], [
                'total_fob' => $computedTotalFob,
                'yarn_cost' => $yarnCost,
                'woven_cost' => $wovenCost,
                'others' => $others,
            ]);
            $pivot->save();
            $bar->advance();
        }
        $bar->finish();
        $this->info('\nDone.');
        return 0;
    }
}
