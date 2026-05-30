<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;

class UpdateBookingStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update booking status from "confirmed" to "approved"';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Updating booking statuses...');

        // Count bookings with "confirmed" status
        $count = Booking::where('status', 'confirmed')->count();

        if ($count === 0) {
            $this->info('No bookings found with "confirmed" status.');
            $this->info('All bookings are already up to date!');
            return 0;
        }

        $this->warn("Found {$count} booking(s) with 'confirmed' status.");
        
        if ($this->confirm('Do you want to update them to "approved"?', true)) {
            // Update the status
            $updated = Booking::where('status', 'confirmed')
                ->update(['status' => 'approved']);

            $this->info("✅ Successfully updated {$updated} booking(s) from 'confirmed' to 'approved'.");
            
            // Show summary
            $this->newLine();
            $this->info('Current booking status summary:');
            $this->table(
                ['Status', 'Count'],
                [
                    ['Pending', Booking::where('status', 'pending')->count()],
                    ['Approved', Booking::where('status', 'approved')->count()],
                    ['Cancelled', Booking::where('status', 'cancelled')->count()],
                ]
            );
        } else {
            $this->warn('Update cancelled.');
        }

        return 0;
    }
}
