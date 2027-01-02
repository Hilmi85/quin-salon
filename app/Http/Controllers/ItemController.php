<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Support\AdminTable;
use App\Support\ItemImage;
use App\Support\ItemOptions;
use App\Support\QueryString;
use App\Support\Text;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        AdminTable::remember($request, 'items');

        $search = AdminTable::search($request);
        $categoryId = $request->integer('category_id');
        $itemType = ItemOptions::canonicalType($request->query('item_type'), true);
        $status = $request->query('is_active');

        $items = Item::with(['category', 'itemType'])
            ->when($search, function ($query, string $search): void {
                $query->where(function ($sub) use ($search): void {
                    QueryString::whereLike($sub, 'name', $search);
                    QueryString::whereLike($sub, 'description', $search, 'or');
                    QueryString::whereLike($sub, 'adat_category', $search, 'or');
                    $sub->orWhereHas('category', function ($categoryQuery) use ($search): void {
                        QueryString::whereLike($categoryQuery, 'cat_name', $search);
                    });
                });
            })
            ->when($categoryId > 0, fn ($query) => $query->where('category_id', $categoryId))
            ->when($itemType, fn ($query) => $query->where('item_type', $itemType))
            ->when(in_array($status, ['0', '1'], true), fn ($query) => $query->where('is_active', (bool) (int) $status))
            ->ordered()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();

        return view('admin.item.index', [
            'items' => $items,
            'categories' => Category::ordered()->get(),
            'itemTypeOptions' => ItemOptions::allTypes(),
        ]);
    }

    public function create(): View
    {
        $item = new Item([
            'is_active' => true,
            'item_type' => array_key_first(ItemOptions::types()) ?? ItemOptions::TYPE_CLOTHING,
            'price' => 0,
            'sort_order' => (int) Item::max('sort_order') + 1,
        ]);

        return $this->form($item);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $imageName = null;

        try {
            if ($request->hasFile('img')) {
                $imageName = ItemImage::store($request->file('img'));
                $validated['img'] = $imageName;
            }

            Item::create($validated);
        } catch (Throwable $exception) {
            ItemImage::delete($imageName);
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Item belum berhasil disimpan. Periksa gambar dan data yang diisi, lalu coba kembali.');
        }

        return AdminTable::redirect($request, 'items.index', [], 'items')->with('success', 'Item berhasil ditambahkan.');
    }

    public function edit(Item $item): View
    {
        return $this->form($item);
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $validated = $this->validated($request, $item);
        $newImage = null;
        $oldImage = $item->img;

        try {
            if ($request->hasFile('img')) {
                $newImage = ItemImage::store($request->file('img'));
                $validated['img'] = $newImage;
            }

            $item->update($validated);
        } catch (Throwable $exception) {
            ItemImage::delete($newImage);
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Item belum berhasil diperbarui. Periksa gambar dan data yang diisi, lalu coba kembali.');
        }

        if ($newImage && $oldImage && $oldImage !== $newImage) {
            ItemImage::deleteIfUnreferenced($oldImage);
        }

        return AdminTable::redirect($request, 'items.index', [], 'items')->with('success', 'Item berhasil diperbarui.');
    }

    public function destroy(Request $request, Item $item): RedirectResponse
    {
        if ($item->bundleItems()->exists()) {
            $item->update(['is_active' => false]);

            return AdminTable::redirect($request, 'items.index', [], 'items')
                ->with('success', 'Item masih terhubung dengan paket, sehingga hanya dinonaktifkan.');
        }

        $image = $item->img;
        $item->delete();

        // Lepas referensi gambar pada baris terhapus agar pengecekan
        // "masih dipakai" tidak menghitung baris ini sendiri.
        if ($image !== null) {
            $item->forceFill(['img' => null])->saveQuietly();
        }

        // Item di-soft-delete dan tidak memiliki fitur restore, jadi berkas
        // gambar beserta turunannya ikut dihapus bila tidak dipakai data lain.
        ItemImage::deleteIfUnreferenced($image);

        return AdminTable::redirect($request, 'items.index', [], 'items')->with('success', 'Item berhasil dihapus.');
    }

    public function updateStatus(Item $item): RedirectResponse
    {
        $isActive = ! (bool) $item->is_active;

        $item->update(['is_active' => $isActive]);

        return back()->with(
            'success',
            $isActive
                ? 'Item berhasil diaktifkan dan dapat ditampilkan kepada pelanggan.'
                : 'Item berhasil dinonaktifkan dan tidak ditampilkan kepada pelanggan.'
        );
    }

    private function form(Item $item): View
    {
        $itemTypeOptions = ItemOptions::types();

        if ($item->item_type && ! array_key_exists($item->item_type, $itemTypeOptions)) {
            $itemTypeOptions[$item->item_type] = ItemOptions::label($item->item_type).' (nonaktif)';
        }

        return view('admin.item.form', [
            'item' => $item,
            'categories' => Category::ordered()->get(),
            'itemTypeOptions' => $itemTypeOptions,
            'priceUnitOptions' => ItemOptions::priceUnits(),
            'genderOptions' => ItemOptions::genders(),
            'themeOptions' => ItemOptions::themeSuggestions(),
        ]);
    }

    private function validated(Request $request, ?Item $item = null): array
    {
        $rawItemType = Text::singleLine($request->input('item_type'));
        $existingItemType = $item?->item_type;

        $request->merge([
            'name' => Text::singleLine($request->input('name')),
            'description' => Text::multiline($request->input('description')),
            'price_unit' => Text::singleLine($request->input('price_unit')),
            'adat_category' => Text::singleLine($request->input('adat_category')),
            'gender' => Text::singleLine($request->input('gender')),
            'item_type' => ItemOptions::canonicalType($rawItemType, true) ?? $rawItemType,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'price_unit' => ['nullable', 'string', 'max:50', Rule::in(ItemOptions::priceUnits())],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
            ],
            'item_type' => [
                'required',
                'string',
                Rule::exists('item_types', 'slug')
                    ->whereNull('deleted_at')
                    ->where(function ($query) use ($existingItemType): void {
                        // Jenis nonaktif tidak boleh dipakai item baru, tetapi
                        // item lama yang sudah memakainya tetap bisa disimpan.
                        $query->where('is_active', true);
                        if (filled($existingItemType)) {
                            $query->orWhere('slug', $existingItemType);
                        }
                    }),
            ],
            'adat_category' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', Rule::in(ItemOptions::genders())],
            'img' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'img.image' => 'File foto harus berupa gambar yang valid.',
            'img.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'img.max' => 'Ukuran foto maksimal 5 MB.',
            'price_unit.in' => 'Satuan harga tidak dikenal.',
            'item_type.exists' => 'Jenis item tidak dikenal. Tambahkan jenis terlebih dahulu melalui menu Jenis.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }
}
