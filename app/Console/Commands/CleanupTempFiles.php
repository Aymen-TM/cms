<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CleanupTempFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cleanup:temp-files {--days=1 : Delete files older than this number of days}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up temporary files from storage';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $days = (int) $this->option('days');
        $cutoffDate = Carbon::now()->subDays($days);
        $disk = Storage::disk('public');
        
        // Get all files in the temp directory
        $files = $disk->allFiles('uploads/temp');
        
        $deleted = 0;
        $failed = 0;
        
        foreach ($files as $file) {
            try {
                // Get the file's last modified time
                $lastModified = Carbon::createFromTimestamp($disk->lastModified($file));
                
                if ($lastModified->lt($cutoffDate)) {
                    if ($disk->delete($file)) {
                        $deleted++;
                        $this->line("Deleted: {$file}");
                    } else {
                        $failed++;
                        $this->error("Failed to delete: {$file}");
                    }
                }
            } catch (\Exception $e) {
                $failed++;
                $this->error("Error processing {$file}: " . $e->getMessage());
            }
        }
        
        $this->info("Cleanup complete. Deleted: {$deleted}, Failed: {$failed}");
        
        return 0;
    }
}
