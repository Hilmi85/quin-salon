<?php

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use App\Support\ItemImage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    $this->admin = User::where('email', 'admin@quinsalon.com')->firstOrFail();
    $this->actingAs($this->admin);
    $this->category = Category::firstOrFail();
});

function uploadPayload(Category $category, string $name, UploadedFile $image): array
{
    return [
        'name' => $name,
        'price' => 1000,
        'price_unit' => 'per hari',
        'category_id' => $category->id,
        'item_type' => 'pakaian',
        'is_active' => '1',
        'sort_order' => 0,
        'img' => $image,
    ];
}

test('upload file php ditolak dan tidak meninggalkan berkas', function () {
    $before = Item::count();
    $filesBefore = glob(public_path('img_item_upload/*'));

    $response = $this->post(route('items.store'), uploadPayload(
        $this->category,
        'QA Upload PHP',
        UploadedFile::fake()->createWithContent('shell.php', '<?php echo "probe";')
    ));

    $response->assertSessionHasErrors('img');

    expect(Item::count())->toBe($before)
        ->and(Item::where('name', 'QA Upload PHP')->exists())->toBeFalse()
        ->and(glob(public_path('img_item_upload/*')))->toHaveCount(count($filesBefore));
});

test('upload gambar valid menghasilkan nama aman beserta derivative webp', function () {
    $response = $this->post(route('items.store'), uploadPayload(
        $this->category,
        'QA Upload Valid',
        UploadedFile::fake()->image('foto.jpg', 1200, 900)
    ));

    $response->assertRedirect(route('items.index'));

    $item = Item::where('name', 'QA Upload Valid')->firstOrFail();
    $imageName = $item->img;

    try {
        $mainDerivative = public_path(ItemImage::DIRECTORY.'/'.ItemImage::optimizedFilename($imageName));
        $responsiveDerivative = public_path(ItemImage::DIRECTORY.'/'.basename($imageName.'.'.ItemImage::RESPONSIVE_DIMENSION.'.optimized.webp'));
        $thumbnailDerivative = public_path(ItemImage::DIRECTORY.'/'.basename($imageName.'.'.ItemImage::THUMBNAIL_DIMENSION.'.optimized.webp'));

        expect($imageName)->toMatch('/^[0-9a-f-]{36}\.(jpg|png|webp)$/')
            ->and(ItemImage::isPubliclyReadable(public_path(ItemImage::DIRECTORY.'/'.$imageName)))->toBeTrue()
            ->and(ItemImage::isPubliclyReadable($mainDerivative))->toBeTrue()
            ->and(ItemImage::isPubliclyReadable($responsiveDerivative))->toBeTrue()
            ->and(ItemImage::isPubliclyReadable($thumbnailDerivative))->toBeTrue();
    } finally {
        ItemImage::delete($imageName);
        $item->forceDelete();
    }
});

test('nama berkas php berisi gambar valid tetap ditolak validasi', function () {
    $before = Item::count();
    $filesBefore = glob(public_path('img_item_upload/*'));
    $fake = UploadedFile::fake()->image('foto.jpg', 400, 300);
    $spoofPath = tempnam(sys_get_temp_dir(), 'qa-spoof-');
    copy($fake->getRealPath(), $spoofPath);

    try {
        $response = $this->post(route('items.store'), uploadPayload(
            $this->category,
            'QA Upload Spoof',
            new UploadedFile($spoofPath, 'shell.php', 'image/jpeg', null, true)
        ));

        $response->assertSessionHasErrors('img');

        expect(Item::count())->toBe($before)
            ->and(Item::where('name', 'QA Upload Spoof')->exists())->toBeFalse()
            ->and(glob(public_path('img_item_upload/*')))->toHaveCount(count($filesBefore));
    } finally {
        @unlink($spoofPath);
    }
});

test('penyimpanan gambar selalu memakai ekstensi whitelist walau sumber bukan format yang didukung', function () {
    $storedName = ItemImage::store(UploadedFile::fake()->image('animasi.gif', 300, 200));

    try {
        expect($storedName)->toMatch('/^[0-9a-f-]{36}\.(jpg|png|webp)$/')
            ->and(is_file(public_path(ItemImage::DIRECTORY.'/'.$storedName)))->toBeTrue();
    } finally {
        ItemImage::delete($storedName);
    }
});
