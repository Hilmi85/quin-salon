<?php

namespace App\Support;

use App\Models\Bundle;
use App\Models\Item;
use App\Models\Testimonial;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ItemImage
{
    public const DIRECTORY = 'img_item_upload';

    public const DEFAULT_FILENAME = 'default.jpg';

    private const MAX_DIMENSION = 1200;

    public const RESPONSIVE_DIMENSION = 640;

    public const THUMBNAIL_DIMENSION = 256;

    private const MAX_PIXELS = 12000000;

    private const WEBP_QUALITY = 78;

    private const RESPONSIVE_WEBP_QUALITY = 74;

    private const THUMBNAIL_WEBP_QUALITY = 70;

    /** @var array<string, string> */
    private static array $urlCache = [];

    /** @var array<string, string|null> */
    private static array $srcsetCache = [];

    /** @var array<string, array{width:int, height:int}> */
    private static array $dimensionsCache = [];

    public static function usesRemoteDisk(): bool
    {
        return config('filesystems.item_images_disk') === 's3'
            && filled(config('filesystems.disks.s3.bucket'));
    }

    /**
     * Berkas di direktori unggahan harus dapat dibaca oleh web server statis,
     * bukan hanya oleh proses PHP (mis. berkas sementara 0600 di shared hosting).
     */
    public static function isPubliclyReadable(string $path): bool
    {
        if (! is_file($path) || ! is_readable($path)) {
            return false;
        }

        clearstatcache(true, $path);
        $permissions = @fileperms($path);

        return $permissions !== false && ($permissions & 0004) !== 0;
    }

    /**
     * Pastikan berkas dapat dibaca web server statis. Di shared hosting yang
     * mengabaikan chmod(), tulis ulang lewat salinan agar memakai mode default
     * direktori (0644) dan bukan mode sementara 0600.
     */
    public static function ensurePubliclyReadable(string $path): bool
    {
        if (self::isPubliclyReadable($path)) {
            return true;
        }

        if (! is_file($path) || ! is_readable($path)) {
            return false;
        }

        $temporaryPath = dirname($path).DIRECTORY_SEPARATOR
            .'.public-'.bin2hex(random_bytes(12)).'.tmp';

        if (! @copy($path, $temporaryPath)) {
            return false;
        }

        if (! self::isPubliclyReadable($temporaryPath)) {
            @chmod($temporaryPath, 0644);
            clearstatcache(true, $temporaryPath);
        }

        if (! self::isPubliclyReadable($temporaryPath)) {
            @unlink($temporaryPath);

            return false;
        }

        if (! @rename($temporaryPath, $path)) {
            if (! @unlink($path) || ! @rename($temporaryPath, $path)) {
                @unlink($temporaryPath);

                return false;
            }
        }

        clearstatcache(true, $path);

        return self::isPubliclyReadable($path);
    }

    public static function url(?string $filename): string
    {
        $filename = $filename ? basename($filename) : self::DEFAULT_FILENAME;
        $cacheKey = self::stateCacheKey($filename);

        if (array_key_exists($cacheKey, self::$urlCache)) {
            return self::$urlCache[$cacheKey];
        }

        if (self::usesRemoteDisk()) {
            return self::$urlCache[$cacheKey] = self::remoteUrl($filename);
        }

        $original = self::DIRECTORY.'/'.$filename;
        $optimized = self::DIRECTORY.'/'.self::optimizedFilename($filename);
        $alternateOptimized = self::DIRECTORY.'/'.self::optimizedFilename($filename, true);

        if (self::isPubliclyReadable(public_path($optimized))) {
            return self::$urlCache[$cacheKey] = asset($optimized);
        }

        if (self::isPubliclyReadable(public_path($alternateOptimized))) {
            return self::$urlCache[$cacheKey] = asset($alternateOptimized);
        }

        if (self::isPubliclyReadable(public_path($original))) {
            return self::$urlCache[$cacheKey] = asset($original);
        }

        return self::$urlCache[$cacheKey] = asset(self::DIRECTORY.'/'.self::DEFAULT_FILENAME);
    }

    public static function srcset(?string $filename): ?string
    {
        if (self::usesRemoteDisk()) {
            return null;
        }

        $filename = $filename ? basename($filename) : self::DEFAULT_FILENAME;
        $cacheKey = self::stateCacheKey($filename);

        if (array_key_exists($cacheKey, self::$srcsetCache)) {
            return self::$srcsetCache[$cacheKey];
        }

        $paths = [
            self::DIRECTORY.'/'.basename($filename.'.'.self::THUMBNAIL_DIMENSION.'.optimized.webp'),
            self::DIRECTORY.'/'.basename($filename.'.'.self::RESPONSIVE_DIMENSION.'.optimized.webp'),
            self::DIRECTORY.'/'.self::optimizedFilename($filename),
            self::DIRECTORY.'/'.self::optimizedFilename($filename, true),
            self::DIRECTORY.'/'.$filename,
        ];
        $sources = [];

        foreach ($paths as $path) {
            $absolutePath = public_path($path);
            if (! self::isPubliclyReadable($absolutePath)) {
                continue;
            }

            $imageInfo = @getimagesize($absolutePath);
            $width = (int) ($imageInfo[0] ?? 0);
            if ($width < 1 || isset($sources[$width])) {
                continue;
            }

            $sources[$width] = asset($path).' '.$width.'w';
        }

        ksort($sources, SORT_NUMERIC);

        return self::$srcsetCache[$cacheKey] = $sources ? implode(', ', $sources) : null;
    }

    public static function dimensions(?string $filename): array
    {
        $filename = $filename ? basename($filename) : self::DEFAULT_FILENAME;
        $cacheKey = self::stateCacheKey($filename);

        if (array_key_exists($cacheKey, self::$dimensionsCache)) {
            return self::$dimensionsCache[$cacheKey];
        }

        if (self::usesRemoteDisk()) {
            $cached = Cache::get(self::dimensionsCacheKey($filename));

            if (is_array($cached) && ! empty($cached['width']) && ! empty($cached['height'])) {
                return self::$dimensionsCache[$cacheKey] = [
                    'width' => (int) $cached['width'],
                    'height' => (int) $cached['height'],
                ];
            }

            return self::$dimensionsCache[$cacheKey] = ['width' => self::MAX_DIMENSION, 'height' => self::MAX_DIMENSION];
        }

        $paths = [
            self::DIRECTORY.'/'.self::optimizedFilename($filename),
            self::DIRECTORY.'/'.self::optimizedFilename($filename, true),
            self::DIRECTORY.'/'.$filename,
        ];

        foreach ($paths as $path) {
            $absolutePath = public_path($path);
            if (! self::isPubliclyReadable($absolutePath)) {
                continue;
            }

            $imageInfo = @getimagesize($absolutePath);
            if (is_array($imageInfo) && ! empty($imageInfo[0]) && ! empty($imageInfo[1])) {
                return self::$dimensionsCache[$cacheKey] = [
                    'width' => (int) $imageInfo[0],
                    'height' => (int) $imageInfo[1],
                ];
            }
        }

        return self::$dimensionsCache[$cacheKey] = ['width' => self::MAX_DIMENSION, 'height' => self::MAX_DIMENSION];
    }

    public static function optimizedFilename(string $filename, bool $alternate = false): string
    {
        return basename($filename).($alternate ? '.v2' : '').'.optimized.webp';
    }

    /**
     * Simpan gambar unggahan admin dan kembalikan nama file yang disimpan pada kolom `img`.
     */
    public static function store(UploadedFile $image): string
    {
        $extension = strtolower(
            $image->guessExtension()
                ?: $image->getClientOriginalExtension()
                ?: 'jpg'
        );
        // Hanya izinkan ekstensi gambar raster yang aman; cegah ekstensi aktif
        // (mis. php/phtml) bila validasi konten ekstensi meloloskan nilai tak dikenal.
        $extension = match ($extension) {
            'jpg', 'jpeg', 'jpe' => 'jpg',
            'png' => 'png',
            'webp' => 'webp',
            default => 'jpg',
        };
        $filename = Str::uuid()->toString().'.'.$extension;

        if (self::usesRemoteDisk()) {
            $dimensions = @getimagesize($image->getRealPath());

            Storage::disk('s3')->putFileAs(
                self::DIRECTORY,
                $image,
                $filename,
                ['visibility' => 'public']
            );

            if (is_array($dimensions) && ! empty($dimensions[0]) && ! empty($dimensions[1])) {
                Cache::forever(self::dimensionsCacheKey($filename), [
                    'width' => (int) $dimensions[0],
                    'height' => (int) $dimensions[1],
                ]);
            }

            self::forgetState($filename);

            return $filename;
        }

        $directory = public_path(self::DIRECTORY);
        File::ensureDirectoryExists($directory, 0755, true);

        $image->move($directory, $filename);
        self::ensurePubliclyReadable($directory.DIRECTORY_SEPARATOR.$filename);

        if (! self::optimizeFile($directory.DIRECTORY_SEPARATOR.$filename)) {
            logger()->notice('Gambar item tersimpan tanpa derivative WebP.');
        } else {
            $storedPath = $directory.DIRECTORY_SEPARATOR.$filename;
            self::optimizeFile($storedPath, false, self::RESPONSIVE_DIMENSION);
            self::optimizeFile($storedPath, false, self::THUMBNAIL_DIMENSION);
        }

        self::forgetState($filename);

        return $filename;
    }

    /**
     * Hapus berkas hanya bila tidak ada item/paket lain yang masih merujuk
     * nama berkas yang sama (mis. gambar bawaan yang dipakai beberapa data).
     */
    public static function deleteIfUnreferenced(?string $filename): void
    {
        if (! $filename) {
            return;
        }

        $filename = basename($filename);

        $stillReferenced = Item::withTrashed()->where('img', $filename)->exists()
            || Bundle::withTrashed()->where('image_path', $filename)->exists()
            || Testimonial::withTrashed()->where('image_path', $filename)->exists();

        if (! $stillReferenced) {
            self::delete($filename);
        }
    }

    public static function delete(?string $filename): void
    {
        if (! $filename) {
            return;
        }

        $filename = basename($filename);

        if (self::usesRemoteDisk()) {
            Storage::disk('s3')->delete(self::DIRECTORY.'/'.$filename);
            Cache::forget(self::dimensionsCacheKey($filename));
            self::forgetState($filename);

            return;
        }

        File::delete([
            public_path(self::DIRECTORY.'/'.$filename),
            public_path(self::DIRECTORY.'/'.self::optimizedFilename($filename)),
            public_path(self::DIRECTORY.'/'.self::optimizedFilename($filename, true)),
            public_path(self::DIRECTORY.'/'.basename($filename.'.'.self::RESPONSIVE_DIMENSION.'.optimized.webp')),
            public_path(self::DIRECTORY.'/'.basename($filename.'.'.self::THUMBNAIL_DIMENSION.'.optimized.webp')),
        ]);

        self::forgetState($filename);
    }

    public static function remoteUrl(string $filename): string
    {
        $path = self::DIRECTORY.'/'.basename($filename);
        $baseUrl = trim((string) config('filesystems.item_image_base_url'));

        if ($baseUrl !== '') {
            // Base URL adalah origin/domain publik bucket (tanpa /img_item_upload),
            // sama seperti AWS_URL yang dipakai Storage::disk('s3')->url($path).
            return rtrim($baseUrl, '/').'/'.$path;
        }

        return Storage::disk('s3')->url($path);
    }

    private static function dimensionsCacheKey(string $filename): string
    {
        return 'item-image-dimensions:'.basename($filename);
    }

    private static function stateCacheKey(string $filename): string
    {
        if (self::usesRemoteDisk()) {
            return 'remote|'.(string) config('filesystems.item_image_base_url').'|'.$filename;
        }

        return 'local|'.$filename;
    }

    private static function forgetState(?string $filename): void
    {
        if (! $filename) {
            return;
        }

        $suffix = '|'.basename($filename);

        foreach (self::$urlCache as $key => $value) {
            if (str_ends_with($key, $suffix)) {
                unset(self::$urlCache[$key]);
            }
        }

        foreach (self::$srcsetCache as $key => $value) {
            if (str_ends_with($key, $suffix)) {
                unset(self::$srcsetCache[$key]);
            }
        }

        foreach (self::$dimensionsCache as $key => $value) {
            if (str_ends_with($key, $suffix)) {
                unset(self::$dimensionsCache[$key]);
            }
        }
    }

    public static function optimizeFile(
        string $sourcePath,
        bool $force = false,
        ?int $maxDimension = null
    ): ?string {
        if (
            ! is_file($sourcePath)
            || ! function_exists('imagecreatefromstring')
            || ! function_exists('imagewebp')
        ) {
            return null;
        }

        $maxDimension ??= self::MAX_DIMENSION;
        $outputPath = $maxDimension === self::MAX_DIMENSION
            ? $sourcePath.'.optimized.webp'
            : $sourcePath.'.'.$maxDimension.'.optimized.webp';

        if ($maxDimension === self::MAX_DIMENSION) {
            $directoryEntries = @scandir(dirname($outputPath)) ?: [];
            if (
                ! is_readable($outputPath)
                && in_array(basename($outputPath), $directoryEntries, true)
            ) {
                $outputPath = $sourcePath.'.v2.optimized.webp';
            }
        }

        if (
            ! $force
            && self::isPubliclyReadable($outputPath)
            && filemtime($outputPath) >= filemtime($sourcePath)
        ) {
            return $outputPath;
        }

        $info = @getimagesize($sourcePath);
        if (
            ! is_array($info)
            || empty($info[0])
            || empty($info[1])
            || ($info[0] * $info[1]) > self::MAX_PIXELS
        ) {
            return null;
        }

        $contents = @file_get_contents($sourcePath);
        $source = $contents === false ? false : @imagecreatefromstring($contents);
        unset($contents);

        if ($source === false) {
            return null;
        }

        if (
            function_exists('exif_read_data')
            && ($info['mime'] ?? null) === 'image/jpeg'
        ) {
            $exif = @exif_read_data($sourcePath);
            $angle = match ((int) ($exif['Orientation'] ?? 1)) {
                3 => 180,
                6 => -90,
                8 => 90,
                default => 0,
            };

            if ($angle !== 0) {
                $background = imagecolorallocatealpha($source, 0, 0, 0, 127);
                $rotated = imagerotate($source, $angle, $background);

                if ($rotated !== false) {
                    imagedestroy($source);
                    $source = $rotated;
                    imagesavealpha($source, true);
                }
            }
        }

        imagealphablending($source, false);
        imagesavealpha($source, true);

        $width = imagesx($source);
        $height = imagesy($source);
        $scale = min(1, $maxDimension / max($width, $height));
        $targetWidth = max(1, (int) round($width * $scale));
        $targetHeight = max(1, (int) round($height * $scale));
        $destination = $source;
        $ownsDestination = false;

        $temporaryPath = null;

        try {
            if ($targetWidth !== $width || $targetHeight !== $height) {
                $destination = imagecreatetruecolor($targetWidth, $targetHeight);
                if ($destination === false) {
                    return null;
                }

                imagealphablending($destination, false);
                imagesavealpha($destination, true);
                $transparent = imagecolorallocatealpha($destination, 0, 0, 0, 127);
                imagefill($destination, 0, 0, $transparent);
                imagecopyresampled(
                    $destination,
                    $source,
                    0,
                    0,
                    0,
                    0,
                    $targetWidth,
                    $targetHeight,
                    $width,
                    $height
                );
                $ownsDestination = true;
            }

            $temporaryPath = dirname($outputPath).DIRECTORY_SEPARATOR
                .'.item-image-'.bin2hex(random_bytes(12)).'.tmp';
            $temporaryHandle = @fopen($temporaryPath, 'xb');
            if ($temporaryHandle === false) {
                $temporaryPath = null;

                return null;
            }
            fclose($temporaryHandle);
            @chmod($temporaryPath, 0644);

            $quality = match ($maxDimension) {
                self::THUMBNAIL_DIMENSION => self::THUMBNAIL_WEBP_QUALITY,
                self::RESPONSIVE_DIMENSION => self::RESPONSIVE_WEBP_QUALITY,
                default => self::WEBP_QUALITY,
            };

            if (! @imagewebp($destination, $temporaryPath, $quality)) {
                @unlink($temporaryPath);

                return null;
            }

            if (! self::ensurePubliclyReadable($temporaryPath)) {
                @unlink($temporaryPath);

                return null;
            }

            if (filesize($temporaryPath) >= filesize($sourcePath)) {
                @unlink($temporaryPath);
                @unlink($outputPath);

                return null;
            }

            @unlink($outputPath);

            if (! @rename($temporaryPath, $outputPath)) {
                @unlink($temporaryPath);

                return null;
            }

            self::forgetState(basename($sourcePath));

            return $outputPath;
        } catch (Throwable) {
            return null;
        } finally {
            if ($temporaryPath !== null && is_file($temporaryPath)) {
                @unlink($temporaryPath);
            }

            if ($ownsDestination) {
                imagedestroy($destination);
            }

            imagedestroy($source);
        }
    }
}
