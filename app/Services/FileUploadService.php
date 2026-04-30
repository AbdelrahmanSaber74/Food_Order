<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    public function upload(UploadedFile $file, string $directory = 'images'): string
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->storeAs($directory, $filename, 'public');
        return $filename;
    }

    public function delete(?string $filename, string $directory = 'images'): void
    {
        if ($filename && Storage::disk('public')->exists("{$directory}/{$filename}")) {
            Storage::disk('public')->delete("{$directory}/{$filename}");
        }
    }

    public function replace(UploadedFile $newFile, ?string $oldFilename, string $directory = 'images'): string
    {
        $this->delete($oldFilename, $directory);
        return $this->upload($newFile, $directory);
    }
}
