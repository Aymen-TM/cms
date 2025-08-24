<?php

namespace App\Helpers;

use App\Services\FileUploadService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Intervention\Image\Facades\Image;

if (!function_exists('upload_file')) {
    /**
     * Upload a file using the FileUploadService
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param array $options
     * @return array|null
     */
    function upload_file(UploadedFile $file, string $directory, array $options = [])
    {
        try {
            $uploadService = app(FileUploadService::class);
            return $uploadService->upload($file, $directory, $options);
        } catch (\Exception $e) {
            \Log::error('File upload failed: ' . $e->getMessage());
            return null;
        }
    }
}

if (!function_exists('delete_file')) {
    /**
     * Delete a file
     *
     * @param string $path
     * @param string $disk
     * @return bool
     */
    function delete_file(string $path, string $disk = 'public'): bool
    {
        try {
            $uploadService = app(FileUploadService::class);
            return $uploadService->delete($path, $disk);
        } catch (\Exception $e) {
            \Log::error('File deletion failed: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('get_file_url')) {
    /**
     * Get the URL for a file
     *
     * @param string|null $path
     * @param string $disk
     * @return string|null
     */
    function get_file_url(?string $path, string $disk = 'public'): ?string
    {
        if (empty($path)) {
            return null;
        }

        try {
            if (filter_var($path, FILTER_VALIDATE_URL)) {
                return $path;
            }
            
            return Storage::disk($disk)->url($path);
        } catch (\Exception $e) {
            \Log::error('Failed to get file URL: ' . $e->getMessage());
            return null;
        }
    }
}

if (!function_exists('resize_image')) {
    /**
     * Resize an image
     *
     * @param string $path
     * @param int|null $width
     * @param int|null $height
     * @param bool $aspectRatio
     * @param string $disk
     * @return string
     */
    function resize_image(
        string $path, 
        ?int $width = null, 
        ?int $height = null, 
        bool $aspectRatio = true,
        string $disk = 'public'
    ): string {
        try {
            if (empty($path)) {
                return '';
            }

            $storage = Storage::disk($disk);
            
            // If no resizing is needed, return the original URL
            if (is_null($width) && is_null($height)) {
                return $storage->url($path);
            }

            // Check if the file exists
            if (!$storage->exists($path)) {
                return '';
            }

            // Create a unique cache key
            $cacheKey = sprintf(
                '%s_%sx%s_%s_%s',
                $path,
                $width ?: 'auto',
                $height ?: 'auto',
                $aspectRatio ? 'ar' : 'noar',
                $storage->lastModified($path)
            );

            $cacheKey = 'image_' . md5($cacheKey);

            // Check if we have a cached version
            if (Cache::has($cacheKey)) {
                return Cache::get($cacheKey);
            }

            // Process the image
            $img = Image::make($storage->get($path));
            
            // Resize with aspect ratio
            $img->resize($width, $height, function ($constraint) use ($aspectRatio) {
                if ($aspectRatio) {
                    $constraint->aspectRatio();
                }
                $constraint->upsize();
            });

            // Generate a unique filename for the resized image
            $pathInfo = pathinfo($path);
            $resizedFilename = sprintf(
                '%s/%s_%sx%s.%s',
                'cache',
                $pathInfo['filename'],
                $width ?: 'auto',
                $height ?: 'auto',
                $pathInfo['extension']
            );

            $resizedPath = 'cache/' . $resizedFilename;

            // Save the resized image
            $storage->put(
                $resizedPath,
                $img->encode(null, 90)
            );

            $url = $storage->url($resizedPath);

            // Cache the URL for future use
            Cache::put($cacheKey, $url, now()->addDays(30));

            return $url;
            
        } catch (\Exception $e) {
            \Log::error('Image resize failed: ' . $e->getMessage());
            return $storage->url($path) ?? '';
        }
    }
}
