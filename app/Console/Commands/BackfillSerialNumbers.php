<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Requisitions\KnitYarnRequisition;
use App\Models\Requisitions\WovenFabricRequisition;

class BackfillSerialNumbers extends Command
{
    protected $signature = 'requisitions:backfill-serials';
    protected $description = 'Backfill serial numbers for knit and woven requisitions';

    public function handle()
    {
    $this->info('Starting sl backfill...');
        
        // Get all requisitions ordered by created_at
        $knitReqs = KnitYarnRequisition::orderBy('created_at')->get();
        $wovenReqs = WovenFabricRequisition::orderBy('created_at')->get();
        
        // Merge and sort by created_at
        $allReqs = collect()
            ->merge($knitReqs->map(fn($r) => ['type' => 'knit', 'model' => $r]))
            ->merge($wovenReqs->map(fn($r) => ['type' => 'woven', 'model' => $r]))
            ->sortBy(fn($item) => $item['model']->created_at);
        
        $sl = 1;
        foreach ($allReqs as $item) {
            $item['model']->update(['sl' => $sl]);
            $this->info("Updated {$item['type']} requisition ID {$item['model']->id} with sl {$sl}");
            $sl++;
        }
        
        $count = $sl - 1;
        $this->info("Backfilled {$count} requisitions with sl values");
        
        return 0;
    }
}
