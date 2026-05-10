<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait UploadFileTrait
{
    public function uploadFile($file, $folder)
    {
        // If no file is provided, return null
        if (!$file) {
            return null;
        }

        // Generate a unique file name
        $fileName = uniqid() . '_' . pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . '.' . $file->getClientOriginalExtension();

        // Store file and get the file path
        $path = $file->move($folder, $fileName);

        return $path;
    }

    /**
     * Delete a file from storage.
     *
     * @param string $path
     * @param string|null $disk
     * @return bool
     */
    public function deleteFile($path, $disk = null)
    {
        // If no path provided, return false
        if (!$path) {
            return false;
        }

        // Set default disk if none provided
        $disk = $disk ?? config('filesystems.default');

        // Delete the file
        return Storage::disk($disk)->delete($path);
    }
}
