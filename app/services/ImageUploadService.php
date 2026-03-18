<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class ImageUploadService
{
    protected $basePath = 'img';
    protected $permissions = 0777;

    /**
     * Upload an image and return the path
     */
    public function upload(UploadedFile $image, string $folder, ?string $oldImage = null): string
    {
        // Delete old image if exists
        if ($oldImage) {
            $this->delete($oldImage);
        }

        // Create folder path
        $uploadPath = public_path($this->basePath . '/' . $folder);
        
        // Create directory if it doesn't exist
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, $this->permissions, true);
        }

        // Generate unique filename
        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        
        // Move file to destination
        $image->move($uploadPath, $filename);

        // Log success
        Log::info('Image uploaded successfully', [
            'path' => $this->basePath . '/' . $folder . '/' . $filename
        ]);

        return $this->basePath . '/' . $folder . '/' . $filename;
    }

    /**
     * Delete an image file
     */
    public function delete(?string $imagePath): bool
    {
        if (!$imagePath) {
            return false;
        }

        $fullPath = public_path($imagePath);
        
        if (file_exists($fullPath) && is_file($fullPath)) {
            unlink($fullPath);
            Log::info('Image deleted successfully', ['path' => $imagePath]);
            return true;
        }

        return false;
    }

    /**
     * Check if image exists
     */
    public function exists(?string $imagePath): bool
    {
        if (!$imagePath) {
            return false;
        }

        return file_exists(public_path($imagePath)) && is_file(public_path($imagePath));
    }
}