<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Donation;
use Illuminate\Support\Facades\Log;

class CleanupPendingDonations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'donations:cleanup-pending';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete pending recurring donations that were abandoned (older than 24h)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting cleanup of pending recurring donations...');

        // Define cutoff time (24 hours ago)
        $cutoff = now()->subHours(24);
        
        // Find and delete records
        // Using soft delete as requested.
        $count = Donation::where('created_at', '<', $cutoff)
            ->where(function($q) {
                $q->where('recurring_status', 'pending_authorization')
                  ->orWhere('status', 'pending_authorization');
            })
            ->delete();

        if ($count > 0) {
            $this->info("Deleted $count pending recurring donations.");
            Log::info("Cleanup: Deleted $count pending recurring donations older than 24 hours.");
        } else {
            $this->info("No pending recurring donations found to cleanup.");
        }
    }
}
