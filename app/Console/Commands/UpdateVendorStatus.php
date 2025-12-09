<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Vendor;

class UpdateVendorStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vendors:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update existing vendors to have active status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $updated = Vendor::whereNull('status')->update(['status' => 'active']);
        $this->info("Updated {$updated} vendors to active status");
        return Command::SUCCESS;
    }
}
