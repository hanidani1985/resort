<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class ImageManager
{
    public static function moveFromTemp(string $tempPath, string $directory): string
    {
        $sourcePath = storage_path('app/public/'.$tempPath);
        $fileName = str_replace('temp/', '', $tempPath);
        $destinationDir = public_path('front/images/'.$directory);

        if (! File::exists($destinationDir)) {
            File::makeDirectory($destinationDir, 0777, true, true);
        }

        $destinationPath = $destinationDir.'/'.$fileName;
        File::copy($sourcePath, $destinationPath);

        return $fileName;
    }

    public static function deleteTemp(string $fileName): void
    {
        $path = storage_path('app/public/temp/'.$fileName);
        if (File::exists($path)) {
            File::delete($path);
        }
    }

    public static function deleteFront(string $fileName, string $directory): void
    {
        $path = public_path('front/images/'.$directory.'/'.$fileName);
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
