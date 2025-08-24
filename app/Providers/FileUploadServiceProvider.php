<?php

namespace App\Providers;

use App\Services\FileUploadService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;

class FileUploadServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(FileUploadService::class, function ($app) {
            return new FileUploadService();
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // Publish configuration file
        $this->publishes([
            __DIR__.'/../../config/upload.php' => config_path('upload.php'),
        ], 'config');
        
        // Ensure upload directories exist
        $this->ensureDirectoriesExist();
    }
    
    /**
     * Ensure all required upload directories exist
     */
    protected function ensureDirectoriesExist()
    {
        $directories = config('upload.directories', []);
        $disk = config('filesystems.default');
        
        foreach ($directories as $directory) {
            if (!Storage::disk($disk)->exists($directory)) {
                Storage::disk($disk)->makeDirectory($directory, 0755, true, true);
            }
        }
    }
}
