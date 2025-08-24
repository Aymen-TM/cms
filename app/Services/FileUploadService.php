<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Intervention\Image\Facades\Image;
use Exception;

class FileUploadService
{
    /**
     * Allowed file types for upload
     */
    protected $allowedMimeTypes = [
        // Images
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
        'image/svg+xml' => 'svg',
        
        // Documents
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.ms-excel' => 'xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
        'text/plain' => 'txt',
        'text/csv' => 'csv',
    ];

    /**
     * Maximum file size in kilobytes
     */
    protected $maxFileSize = 10240; // 10MB

    /**
     * Upload a file with validation
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param array $options
     * @return array
     * @throws \Exception
     */
    public function upload(UploadedFile $file, string $directory, array $options = [])
    {
        // Set options
        $options = array_merge([
            'max_size' => $this->maxFileSize,
            'allowed_types' => array_keys($this->allowedMimeTypes),
            'resize' => null, // ['width' => 1000, 'height' => 1000, 'aspect_ratio' => true]
            'visibility' => 'public',
            'use_original_name' => false,
            'disk' => 'public',
        ], $options);

        // Validate file size
        if ($file->getSize() > ($options['max_size'] * 1024)) {
            throw new Exception("File size exceeds maximum allowed size of {$options['max_size']}KB");
        }

        // Validate MIME type
        $mimeType = $file->getMimeType();
        if (!in_array($mimeType, $options['allowed_types'])) {
            throw new Exception("File type {$mimeType} is not allowed");
        }

        // Generate a safe filename
        $extension = $file->getClientOriginalExtension();
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $safeName = $options['use_original_name'] 
            ? Str::slug($originalName) . '.' . $extension
            : Str::random(40) . '.' . $extension;

        // Define the full path
        $path = rtrim($directory, '/') . '/' . ltrim($safeName, '/');

        // Handle image resizing if needed
        if ($options['resize'] && $this->isImage($mimeType)) {
            $this->processImage($file, $path, $options['resize'], $options['disk']);
        } else {
            // Store the file normally
            Storage::disk($options['disk'])->putFileAs(
                dirname($path),
                $file,
                basename($path),
                $options['visibility']
            );
        }

        return [
            'path' => $path,
            'name' => $originalName . '.' . $extension,
            'size' => $file->getSize(),
            'mime_type' => $mimeType,
            'url' => Storage::disk($options['disk'])->url($path),
        ];
    }

    /**
     * Process and resize an image
     *
     * @param UploadedFile $file
     * @param string $path
     * @param array $options
     * @param string $disk
     * @return void
     */
    protected function processImage(UploadedFile $file, string $path, array $options, string $disk)
    {
        $img = Image::make($file->getRealPath());
        
        // Resize with aspect ratio
        if (isset($options['width']) || isset($options['height'])) {
            $img->resize(
                $options['width'] ?? null,
                $options['height'] ?? null,
                function ($constraint) use ($options) {
                    if (isset($options['aspect_ratio']) && $options['aspect_ratio']) {
                        $constraint->aspectRatio();
                    }
                    $constraint->upsize();
                }
            );
        }

        // Save the image
        Storage::disk($disk)->put(
            $path,
            $img->encode(pathinfo($path, PATHINFO_EXTENSION), 90),
            $options['visibility'] ?? 'public'
        );
    }

    /**
     * Delete a file
     *
     * @param string $path
     * @param string $disk
     * @return bool
     */
    public function delete(string $path, string $disk = 'public'): bool
    {
        if (Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }
        return false;
    }

    /**
     * Check if the file is an image
     *
     * @param string $mimeType
     * @return bool
     */
    protected function isImage(string $mimeType): bool
    {
        return strpos($mimeType, 'image/') === 0;
    }
}
