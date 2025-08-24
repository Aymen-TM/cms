<?php

namespace App\Console\Commands;

use App\Models\PackagePurchase;
use App\Models\Listing;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckExpiredPackages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'packages:check-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expired packages and deactivate users and their listings';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = Carbon::today()->toDateString();
        
        // Find all active package purchases that have expired
        $expiredPurchases = PackagePurchase::where('package_end_date', '<', $today)
            ->where('currently_active', 1)
            ->with('user')
            ->get();

        $deactivatedCount = 0;
        $deactivatedListings = 0;

        foreach ($expiredPurchases as $purchase) {
            try {
                // Deactivate the user
                if ($purchase->user) {
                    $purchase->user->update([
                        'status' => 0, // Assuming 0 means inactive
                        'package_end_date' => $purchase->package_end_date
                    ]);
                    $deactivatedCount++;

                    // Deactivate all active listings for this user
                    $affectedRows = Listing::where('user_id', $purchase->user->id)
                        ->where('listing_status', 'Active')
                        ->update(['listing_status' => 'Inactive']);
                        
                    $deactivatedListings += $affectedRows;
                }

                // Mark the package as inactive
                $purchase->update(['currently_active' => 0]);
                
            } catch (\Exception $e) {
                Log::error("Failed to process expired package for user {$purchase->user_id}: " . $e->getMessage());
            }
        }

        $this->info("Processed {$expiredPurchases->count()} expired packages. Deactivated {$deactivatedCount} users and {$deactivatedListings} listings.");
        Log::info("Processed {$expiredPurchases->count()} expired packages. Deactivated {$deactivatedCount} users and {$deactivatedListings} listings.");

        return 0;
    }
}
