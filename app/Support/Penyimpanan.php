<?php

namespace App\Support;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

class Penyimpanan
{
    public static function fotoDisk(): string
    {
        return config('filesystems.default', 'public');
    }
    
    public static function ktpDisk(): string
    {
        return config('filesystems.ktp_disk', 'local');
    }

    public static function foto(): FilesystemAdapter
    {
        return Storage::disk(self::fotoDisk());
    }

    public static function ktp(): FilesystemAdapter
    {
        return Storage::disk(self::ktpDisk());
    }

    // Alamat publik foto: lokal tetap memakai asset(), bucket memakai url() dari disk
    public static function urlFoto(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return self::fotoDisk() === 'public'
            ? asset('storage/' . $path)
            : self::foto()->url($path);
    }
}