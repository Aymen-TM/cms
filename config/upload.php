<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Upload Settings
    |--------------------------------------------------------------------------
    |
    | Configure various settings related to file uploads including allowed
    | file types, maximum file sizes, and storage locations.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Maximum File Size (in KB)
    |--------------------------------------------------------------------------
    |
    | The maximum allowed file size for uploads in kilobytes.
    | Default: 10240 (10MB)
    |
    */
    'max_file_size' => env('UPLOAD_MAX_SIZE', 10240),

    /*
    |--------------------------------------------------------------------------
    | Allowed MIME Types
    |--------------------------------------------------------------------------
    |
    | The MIME types that are allowed for uploads. Files with MIME types not
    | in this list will be rejected.
    |
    */
    'allowed_mime_types' => [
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
    ],

    /*
    |--------------------------------------------------------------------------
    | Image Processing Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for image processing options.
    |
    */
    'image' => [
        // Default quality for JPEG images (0-100)
        'quality' => 90,
        
        // Default resize settings
        'resize' => [
            'enabled' => true,
            'max_width' => 2000,
            'max_height' => 2000,
            'aspect_ratio' => true,
            'upsize' => false,
        ],
        
        // Thumbnail settings
        'thumbnail' => [
            'enabled' => true,
            'width' => 300,
            'height' => 300,
            'aspect_ratio' => true,
            'crop' => false,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Storage Directories
    |--------------------------------------------------------------------------
    |
    | Default storage directories for different types of uploads.
    |
    */
    'directories' => [
        'images' => 'uploads/images',
        'documents' => 'uploads/documents',
        'temp' => 'uploads/temp',
        'profile' => 'uploads/profiles',
        'banners' => 'uploads/banners',
        'listings' => 'uploads/listings',
    ],

    /*
    |--------------------------------------------------------------------------
    | File Naming Strategy
    |--------------------------------------------------------------------------
    |
    | Strategy for generating filenames for uploaded files.
    | Options: 'random', 'original', 'hashed', 'timestamp'
    |
    */
    'naming_strategy' => 'random',

    /*
    |--------------------------------------------------------------------------
    | Cleanup Settings
    |--------------------------------------------------------------------------
    |
    | Settings for cleaning up old or orphaned files.
    |
    */
    'cleanup' => [
        'enabled' => true,
        'delete_after_days' => 1, // Delete temporary files after 1 day
        'schedule' => 'daily', // How often to run the cleanup
    ],

    /*
    |--------------------------------------------------------------------------
    | Virus Scanning
    |--------------------------------------------------------------------------
    |
    | Settings for virus scanning of uploaded files.
    |
    */
    'virus_scan' => [
        'enabled' => env('UPLOAD_VIRUS_SCAN', false),
        'clamav_socket' => env('CLAMAV_SOCKET', '/var/run/clamav/clamd.ctl'),
    ],
];
