<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FileUploadRequest;
use App\Traits\HandlesFileUploads;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadController extends Controller
{
    use HandlesFileUploads;

    /**
     * Upload a file
     *
     * @param FileUploadRequest $request
     * @return JsonResponse
     */
    public function upload(FileUploadRequest $request)
    {
        try {
            $file = $request->file('file');
            $directory = $request->input('directory', 'uploads');
            
            // Get file type (image, document, etc.)
            $fileType = $this->getFileType($file->getMimeType());
            
            // Set upload directory based on file type
            $uploadDir = config("upload.directories.{$fileType}", 'uploads/' . $fileType);
            
            // Generate a unique filename
            $filename = $this->generateFilename($file);
            
            // Upload the file
            $uploadedFile = $this->uploadFile($file, $uploadDir, [
                'use_original_name' => false,
                'resize' => $fileType === 'images' ? [
                    'width' => config('upload.image.resize.max_width', 2000),
                    'height' => config('upload.image.resize.max_height', 2000),
                    'aspect_ratio' => true,
                ] : null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully',
                'data' => [
                    'path' => $uploadedFile['path'],
                    'url' => $uploadedFile['url'],
                    'name' => $uploadedFile['name'],
                    'size' => $uploadedFile['size'],
                    'mime_type' => $uploadedFile['mime_type'],
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'File upload failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete an uploaded file
     *
     * @param string $path
     * @return JsonResponse
     */
    public function delete(string $path)
    {
        try {
            // Decode URL-encoded path
            $path = urldecode($path);
            
            // Only allow deleting files from upload directories
            if (!Str::startsWith($path, 'uploads/')) {
                throw new \Exception('Invalid file path');
            }
            
            // Delete the file
            $deleted = $this->deleteFile($path);
            
            if (!$deleted) {
                throw new \Exception('File not found or could not be deleted');
            }
            
            return response()->json([
                'success' => true,
                'message' => 'File deleted successfully',
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'File deletion failed: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * Get the file type based on MIME type
     *
     * @param string $mimeType
     * @return string
     */
    protected function getFileType(string $mimeType): string
    {
        if (strpos($mimeType, 'image/') === 0) {
            return 'images';
        }
        
        if (strpos($mimeType, 'application/') === 0) {
            return 'documents';
        }
        
        return 'other';
    }
    
    /**
     * Generate a secure filename
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @return string
     */
    protected function generateFilename($file): string
    {
        $extension = $file->getClientOriginalExtension();
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        
        // Generate a random string for the filename
        $randomString = Str::random(32);
        
        // Sanitize the original filename
        $safeName = Str::slug($originalName);
        
        // Combine random string with sanitized original name
        return "{$randomString}-{$safeName}.{$extension}";
    }
}
