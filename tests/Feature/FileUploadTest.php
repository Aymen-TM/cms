<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_upload_a_file()
    {
        Storage::fake('public');
        
        $file = UploadedFile::fake()->image('test.jpg');
        
        $response = $this->postJson('/api/v1/upload', [
            'file' => $file,
        ]);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'path',
                    'url',
                    'name',
                    'size',
                    'mime_type',
                ]
            ]);
        
        // Assert the file was stored
        Storage::disk('public')->assertExists($response->json('data.path'));
    }
    
    /** @test */
    public function it_validates_file_type()
    {
        Storage::fake('public');
        
        $file = UploadedFile::fake()->create('test.php', 100, 'application/x-php');
        
        $response = $this->postJson('/api/v1/upload', [
            'file' => $file,
        ]);
        
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['file']);
    }
    
    /** @test */
    public function it_validates_file_size()
    {
        Storage::fake('public');
        
        // Create a file larger than the allowed size (10MB)
        $file = UploadedFile::fake()->create('test.jpg', 15000); // 15MB
        
        $response = $this->postJson('/api/v1/upload', [
            'file' => $file,
        ]);
        
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['file']);
    }
    
    /** @test */
    public function it_can_delete_an_uploaded_file()
    {
        Storage::fake('public');
        
        // First, upload a file
        $file = UploadedFile::fake()->image('test.jpg');
        $path = $file->store('uploads/test', 'public');
        
        // Now try to delete it
        $response = $this->actingAs(
            \App\Models\User::factory()->create()
        )->deleteJson('/api/v1/files/' . urlencode($path));
        
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'File deleted successfully',
        ]);
        
        // Assert the file was deleted
        Storage::disk('public')->assertMissing($path);
    }
    
    /** @test */
    public function it_prevents_deleting_files_outside_upload_directory()
    {
        $response = $this->actingAs(
            \App\Models\User::factory()->create()
        )->deleteJson('/api/v1/files/../../some/important/file.txt');
        
        $response->assertStatus(403);
    }
}
