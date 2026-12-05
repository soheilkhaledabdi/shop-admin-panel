<?php

function storeUploadedFile($file, $directory): string
{
    $extension = $file->getClientOriginalExtension();
    $randomName = uniqid('image_', true).'.'.$extension;
    $disk = config('filesystems.upload_disk', config('filesystems.default', 'public'));

    if ($disk === 'local') {
        $disk = 'public';
    }

    return $file->storeAs($directory, $randomName, $disk);
}

function publicStorageUrl(?string $path): ?string
{
    if (! $path) {
        return null;
    }

    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }

    $disk = config('filesystems.upload_disk', config('filesystems.default', 'public'));

    if ($disk === 's3') {
        return \Illuminate\Support\Facades\Storage::disk('s3')->url($path);
    }

    return asset('storage/'.$path);
}
