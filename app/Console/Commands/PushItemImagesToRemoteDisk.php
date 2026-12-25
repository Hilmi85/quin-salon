<?php

namespace App\Console\Commands;

use App\Support\ItemImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class PushItemImagesToRemoteDisk extends Command
{
    protected $signature = 'images:push {--force : Unggah ulang walau file sudah ada di remote disk}';

    protected $description = 'Upload gambar katalog dari public/img_item_upload ke disk R2/S3 yang dikonfigurasi';

    public function handle(): int
    {
        if (! ItemImage::usesRemoteDisk()) {
            $this->error('Remote disk belum aktif. Set ITEM_IMAGES_DISK=s3 dan lengkapi konfigurasi AWS_* terlebih dahulu.');

            return self::FAILURE;
        }

        $directory = public_path(ItemImage::DIRECTORY);

        if (! is_dir($directory)) {
            $this->error('Direktori gambar tidak ditemukan.');

            return self::FAILURE;
        }

        $disk = Storage::disk('s3');
        $force = (bool) $this->option('force');
        $uploaded = 0;
        $skipped = 0;

        foreach (glob($directory.DIRECTORY_SEPARATOR.'*') ?: [] as $path) {
            if (! is_file($path)) {
                continue;
            }

            $filename = basename($path);
            $remotePath = ItemImage::DIRECTORY.'/'.$filename;

            if (! $force && $disk->exists($remotePath)) {
                $skipped++;

                continue;
            }

            $handle = fopen($path, 'rb');

            if ($handle === false) {
                continue;
            }

            $disk->writeStream($remotePath, $handle, ['visibility' => 'public']);

            if (is_resource($handle)) {
                fclose($handle);
            }

            $uploaded++;
        }

        $this->refreshDimensionCache($directory);

        $this->info("Selesai: {$uploaded} diunggah, {$skipped} dilewati.");

        return self::SUCCESS;
    }

    private function refreshDimensionCache(string $directory): void
    {
        foreach (glob($directory.DIRECTORY_SEPARATOR.'*') ?: [] as $path) {
            $filename = basename($path);

            if (str_ends_with(strtolower($filename), '.webp')) {
                continue;
            }

            $info = @getimagesize($path);

            if (! is_array($info) || empty($info[0]) || empty($info[1])) {
                continue;
            }

            Cache::forever('item-image-dimensions:'.$filename, [
                'width' => (int) $info[0],
                'height' => (int) $info[1],
            ]);
        }
    }
}
