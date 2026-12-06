<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Helper upload gambar. File disimpan langsung ke public/uploads/{folder}
 * sehingga tidak perlu "php artisan storage:link".
 */
class ImageUploader
{
    /** Simpan file, kembalikan path relatif (contoh: uploads/articles/abc.jpg). */
    public static function store(UploadedFile $file, string $folder): string
    {
        $directory = public_path('uploads/'.$folder);
        File::ensureDirectoryExists($directory);

        $extension = $file->guessExtension() ?: 'jpg';
        $filename  = Str::uuid()->toString().'.'.$extension;

        $file->move($directory, $filename);

        return 'uploads/'.$folder.'/'.$filename;
    }

    /** Hapus file lama (hanya yang berada di folder uploads/). */
    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && ! str_contains($path, '..')) {
            File::delete(public_path($path));
        }
    }
}
