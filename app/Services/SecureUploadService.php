<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SecureUploadService
{
    public static function upload(UploadedFile $file, string $folder): string
    {
     
        $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg'];

        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \Exception('Invalid file type. Only JPG and PNG allowed.');
        }

  
        if ($file->getSize() > 10 * 1024 * 1024) {
            throw new \Exception('File too large. Max size is 10MB.');
        }

        $filename = Str::uuid()->toString() . '.' . $file->extension();
        $path = $file->storeAs("user_requests/{$folder}", $filename, 'private');
        return $path;
    }
}

