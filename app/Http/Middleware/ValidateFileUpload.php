<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Exception;

class ValidateFileUpload
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->hasFile('file')) {
            return $next($request);
        }

        $file = $request->file('file');
        
        try {
            $this->validateFile($file);
            return $next($request);
            
        } catch (Exception $e) {
            Log::warning('File upload validation failed', [
                'file' => $file->getClientOriginalName(),
                'error' => $e->getMessage(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Validate the uploaded file
     *
     * @param UploadedFile $file
     * @throws \Exception
     */
    protected function validateFile(UploadedFile $file)
    {
        // Check file size
        $maxSize = config('upload.max_file_size', 10240) * 1024; // Convert KB to bytes
        if ($file->getSize() > $maxSize) {
            throw new Exception("File size exceeds maximum allowed size of " . 
                number_format($maxSize / 1024 / 1024, 2) . "MB");
        }

        // Check MIME type
        $mimeType = $file->getMimeType();
        $allowedTypes = array_keys(config('upload.allowed_mime_types', []));
        
        if (!in_array($mimeType, $allowedTypes)) {
            throw new Exception("File type '{$mimeType}' is not allowed");
        }

        // Check file extension
        $extension = strtolower($file->getClientOriginalExtension());
        $allowedExtensions = array_values(config('upload.allowed_mime_types', []));
        
        if (!in_array($extension, $allowedExtensions)) {
            throw new Exception("File extension '{$extension}' is not allowed");
        }

        // Check for double extensions
        $filename = $file->getClientOriginalName();
        if (preg_match('/\.(php|phtml|phar|js|jsp|asp|aspx|sh|bat|cmd|exe|dll|so|bin)\.[^.]+$/i', $filename)) {
            throw new Exception('Multiple file extensions are not allowed');
        }

        // Check for null bytes in filename (indicates possible attack)
        if (strpos($filename, '\0') !== false) {
            throw new Exception('Invalid filename');
        }

        // Check for potentially malicious content in the file
        if ($this->isMalicious($file)) {
            throw new Exception('File contains potentially malicious content');
        }
    }

    /**
     * Check if the file contains potentially malicious content
     *
     * @param UploadedFile $file
     * @return bool
     */
    protected function isMalicious(UploadedFile $file): bool
    {
        // Check for PHP tags in the first few KB of the file
        $content = file_get_contents($file->getRealPath(), false, null, 0, 4096);
        
        // Check for PHP tags, script tags, etc.
        $dangerousPatterns = [
            '/<\?php/i',
            '/<\?=/i',
            '/<script\b[^>]*>(.*?)<\/script>/is',
            '/<\?[^\w\s=]/i',
            '/<\?(php)?[^\n]*\?>/i',
            '/<\%[^\n]*\%>/i',
            '/<\?[^\n]*\?>/i',
            '/<\%=[^\n]*\%>/i',
            '/<\?=[^\n]*\?>/i',
            '/<\?[^\n]*\?>/i',
            '/<\%[^\n]*\%>/i',
            '/<\?[^\n]*\?>/i',
            '/<\%=[^\n]*\%>/i',
            '/<\?=[^\n]*\?>/i',
            '/<\?[^\n]*\?>/i',
            '/<\%[^\n]*\%>/i',
            '/<\?[^\n]*\?>/i',
            '/<\%=[^\n]*\%>/i',
            '/<\?=[^\n]*\?>/i',
            '/<\?[^\n]*\?>/i',
            '/<\%[^\n]*\%>/i',
            '/<\?[^\n]*\?>/i',
            '/<\%=[^\n]*\%>/i',
            '/<\?=[^\n]*\?>/i',
        ];

        foreach ($dangerousPatterns as $pattern) {
            if (preg_match($pattern, $content)) {
                return true;
            }
        }

        return false;
    }
}
