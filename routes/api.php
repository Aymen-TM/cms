<?php

use App\Http\Controllers\Api\FileUploadController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

/*
|--------------------------------------------------------------------------
| File Upload Routes
|--------------------------------------------------------------------------
|
| These routes handle file uploads with security measures in place.
|
*/

// Public routes
Route::prefix('v1')->group(function () {
    // File upload endpoint
    Route::post('/upload', [FileUploadController::class, 'upload'])
        ->middleware(['throttle:10,1']) // Limit to 10 requests per minute
        ->name('api.upload');
    
    // File delete endpoint (protected by auth)
    Route::delete('/files/{path}', [FileUploadController::class, 'delete'])
        ->where('path', '.*') // Allow forward slashes in the path
        ->middleware(['auth:sanctum', 'throttle:60,1'])
        ->name('api.file.delete');
});
