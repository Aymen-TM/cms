<?php

namespace App\Traits;

use App\Services\FileUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * Trait HandlesFileUploads
 * 
 * Provides methods for handling file uploads in controllers
 */
trait HandlesFileUploads
{
    /**
     * Upload a file using the FileUploadService
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param array $options
     * @return array
     */
    protected function uploadFile(UploadedFile $file, string $directory, array $options = [])
    {
        try {
            $uploadService = app(FileUploadService::class);
            
            // Set default options
            $options = array_merge([
                'resize' => null,
                'use_original_name' => false,
                'disk' => 'public',
                'visibility' => 'public',
            ], $options);

            return $uploadService->upload($file, $directory, $options);
            
        } catch (Exception $e) {
            Log::error('File upload failed: ' . $e->getMessage(), [
                'file' => $file->getClientOriginalName(),
                'directory' => $directory,
                'options' => $options,
            ]);
            
            throw $e;
        }
    }

    /**
     * Delete a file
     *
     * @param string $path
     * @param string $disk
     * @return bool
     */
    protected function deleteFile(string $path, string $disk = 'public'): bool
    {
        try {
            $uploadService = app(FileUploadService::class);
            return $uploadService->delete($path, $disk);
        } catch (Exception $e) {
            Log::error('File deletion failed: ' . $e->getMessage(), [
                'path' => $path,
                'disk' => $disk,
            ]);
            return false;
        }
    }

    /**
     * Handle file upload from request
     *
     * @param string $fieldName
     * @param string $directory
     * @param array $options
     * @return array|null
     */
    protected function handleFileUpload(string $fieldName, string $directory, array $options = [])
    {
        if (!$this->hasFile($fieldName)) {
            return null;
        }

        $file = $this->file($fieldName);
        
        // Add validation for file type and size
        $this->validate([
            $fieldName => [
                'file',
                'mimes:' . implode(',', array_keys(config('filesystems.allowed_mime_types', []))),
                'max:' . (config('filesystems.upload_max_size', 10240)),
            ],
        ]);

        return $this->uploadFile($file, $directory, $options);
    }

    /**
     * Get the disk to use for file uploads
     *
     * @return string
     */
    protected function getFileDisk(): string
    {
        return config('filesystems.default', 'public');
    }
}
