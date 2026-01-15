<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Order;
use Illuminate\Console\Command;

class CleanupPendingOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cleanup-pending-orders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        
        $cutoffDate = Carbon::now()->subDays(7);

         Order::query()
            ->where('status', 'pending')
            ->where('created_at', '<', $cutoffDate)
            ->whereDoesntHave('items')
            ->delete();
            // $this->info('pending order  deleted!'. $cutoffDate);
    }
}
