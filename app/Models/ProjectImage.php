<?php

namespace App\Models;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ProjectImage
{
    public static function store(UploadedFile $file): string
    {
        $path = 'database/'.Str::uuid();
        DB::table('project_images')->insert([
            'path' => $path,
            'mime' => $file->getMimeType(),
            'content' => base64_encode($file->getContent()),
        ]);

        return $path;
    }

    public static function remove(string $path): void
    {
        DB::table('project_images')->where('path', $path)->delete();
    }

    public static function serve(string $path): StreamedResponse
    {
        $image = DB::table('project_images')->where('path', $path)->first();
        abort_unless($image && in_array($image->mime, ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        return response()->stream(function () use ($image) {
            echo base64_decode($image->content, true);
        }, 200, [
            'Content-Type' => $image->mime,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
