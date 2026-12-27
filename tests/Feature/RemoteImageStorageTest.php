<?php

use App\Support\ItemImage;

test('gambar remote memakai base url kustom beserta direktori img_item_upload', function () {
    config([
        'filesystems.item_images_disk' => 's3',
        'filesystems.disks.s3.bucket' => 'quin-salon',
        'filesystems.disks.s3.url' => 'https://cdn.example.test/',
        'filesystems.item_image_base_url' => 'https://images.quinsalon.my.id/',
    ]);

    expect(ItemImage::usesRemoteDisk())->toBeTrue()
        ->and(ItemImage::url('foto.jpg'))
        ->toBe('https://images.quinsalon.my.id/img_item_upload/foto.jpg');
});

test('gambar remote memakai AWS_URL saat base url kustom kosong', function () {
    config([
        'filesystems.item_images_disk' => 's3',
        'filesystems.disks.s3.bucket' => 'quin-salon',
        'filesystems.disks.s3.url' => 'https://pub-contoh.r2.dev',
        'filesystems.item_image_base_url' => null,
    ]);

    expect(ItemImage::url('foto.webp'))
        ->toBe('https://pub-contoh.r2.dev/img_item_upload/foto.webp');
});

test('content security policy mengizinkan origin gambar r2 yang dikonfigurasi', function () {
    config([
        'filesystems.item_images_disk' => 's3',
        'filesystems.disks.s3.bucket' => 'quin-salon',
        'filesystems.disks.s3.url' => 'https://images.quinsalon.my.id',
        'filesystems.item_image_base_url' => 'https://images.quinsalon.my.id',
    ]);

    $response = $this->get('/');

    $response->assertOk();

    $csp = (string) $response->headers->get('Content-Security-Policy');

    expect($csp)
        ->toContain('img-src')
        ->toContain('https://images.quinsalon.my.id')
        ->and(substr_count($csp, 'https://images.quinsalon.my.id'))->toBe(1);
});
