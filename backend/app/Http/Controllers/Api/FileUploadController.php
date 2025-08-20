<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadController extends Controller
{
    /**
     * Upload an image file
     */
    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        try {
            $file = $request->file('image');
            
            // Debug: Check if file is received
            if (!$file) {
                return response()->json([
                    'success' => false,
                    'message' => 'No file received'
                ], 400);
            }
            
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            
            // Store in public/images directory using the public disk
            $stored = $file->storeAs('images', $fileName, 'public');
            
            // Debug: Check if file was stored
            if (!$stored) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to store file'
                ], 500);
            }
            
            // Get the public URL using Storage::url with the public disk
            $url = Storage::disk('public')->url('images/' . $fileName);
            
            // Force the correct port if the URL doesn't have it
            if (str_contains($url, 'localhost/storage/') && !str_contains($url, 'localhost:8001')) {
                $url = str_replace('http://localhost', 'http://localhost:8001', $url);
            }

            return response()->json([
                'success' => true,
                'url' => $url,
                'filename' => $fileName,
                'message' => 'Image uploaded successfully',
                'debug' => [
                    'stored_path' => $stored,
                    'full_url' => $url
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload image: ' . $e->getMessage()
            ], 500);
        }
    }
}
