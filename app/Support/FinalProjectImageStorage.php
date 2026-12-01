<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use RuntimeException;

final class FinalProjectImageStorage
{
    public static function store(UploadedFile $file, string $directory, int $width, int $height): string
    {
        $image = (new ImageManager(new Driver))
            ->read($file->getPathname())
            ->cover($width, $height)
            ->toJpeg(85);

        $path = $directory.'/'.Str::uuid().'.jpg';

        if (! Storage::disk('public')->put($path, (string) $image)) {
            throw new RuntimeException('Unable to store the uploaded image.');
        }

        return $path;
    }
}
