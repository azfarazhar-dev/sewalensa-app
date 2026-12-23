<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use RuntimeException;

class DompdfFontCache
{
    public static function path(): string
    {
        $path = sys_get_temp_dir().DIRECTORY_SEPARATOR.'sewalensa-dompdf-'.substr(hash('sha256', base_path()), 0, 16);

        File::ensureDirectoryExists($path, 0700);

        if (! is_dir($path) || ! is_writable($path)) {
            throw new RuntimeException('The PDF font cache directory is not writable.');
        }

        return $path;
    }
}
