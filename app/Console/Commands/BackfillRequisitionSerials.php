<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Requisitions\KnitYarnRequisition;
use App\Models\Requisitions\WovenFabricRequisition;

class BackfillRequisitionSerials extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'requisitions:backfill-serials';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backfill sl for existing requisitions (oldest = 1, newest = max)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
    $this->info('Starting sl backfill...');
        
        // Get all knit requisitions ordered by created_at
        $knitRequisitions = KnitYarnRequisition::orderBy('created_at', 'asc')->get();
        $this->info('Found ' . $knitRequisitions->count() . ' knit requisitions');
        
        // Get all woven requisitions ordered by created_at
        $wovenRequisitions = WovenFabricRequisition::orderBy('created_at', 'asc')->get();
        $this->info('Found ' . $wovenRequisitions->count() . ' woven requisitions');
        
        // Merge and sort by created_at
        $allRequisitions = $knitRequisitions->merge($wovenRequisitions)
            ->sortBy('created_at')
            ->values();
        
        $this->info('Total requisitions to process: ' . $allRequisitions->count());
        
        if ($allRequisitions->isEmpty()) {
            $this->warn('No requisitions found to backfill');
            return 0;
        }
        
        // Assign sequential serial numbers
        $serial = 1;
        $bar = $this->output->createProgressBar($allRequisitions->count());
        $bar->start();
        
        foreach ($allRequisitions as $req) {
            $req->sl = $serial;
            $req->save();
            $serial++;
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
    $this->info('✓ Successfully backfilled sl values (1 to ' . ($serial - 1) . ')');
        
        return 0;
    }
}
