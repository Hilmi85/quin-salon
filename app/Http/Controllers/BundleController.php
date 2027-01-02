<?php

namespace App\Http\Controllers;

use App\Models\Bundle;
use App\Models\Item;
use App\Support\AdminTable;
use App\Support\ItemImage;
use App\Support\QueryString;
use App\Support\Text;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class BundleController extends Controller
{
    public function index(Request $request): View
    {
        AdminTable::remember($request, 'bundles');

        $search = AdminTable::search($request);
        $status = $request->query('is_active');

        $bundles = Bundle::withCount('bundleItems')
            ->with('bundleItems.item')
            ->when($search, function ($query, string $search): void {
                $query->where(function ($sub) use ($search): void {
                    QueryString::whereLike($sub, 'bundle_code', $search);
                    QueryString::whereLike($sub, 'bundle_name', $search, 'or');
                    QueryString::whereLike($sub, 'description', $search, 'or');
                    QueryString::whereLike($sub, 'package_category', $search, 'or');
                });
            })
            ->when(in_array($status, ['0', '1'], true), fn ($query) => $query->where('is_active', (bool) (int) $status))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();

        return view('admin.bundle.index', compact('bundles'));
    }

    public function create(): View
    {
        $bundle = new Bundle(['is_active' => true, 'price' => 0]);

        return $this->form($bundle);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $payload = $this->payload($request, $validated);
        $image = null;

        try {
            if ($request->hasFile('image')) {
                $image = ItemImage::store($request->file('image'));
                $payload['image_path'] = $image;
            }

            DB::transaction(function () use ($payload, $validated): void {
                $bundle = Bundle::create($payload);
                $this->syncItems($bundle, $validated);
            });
        } catch (Throwable $exception) {
            ItemImage::delete($image);
            report($exception);

            return back()->withInput()->with('error', 'Bundle belum berhasil disimpan. Periksa data dan gambar lalu coba kembali.');
        }

        return AdminTable::redirect($request, 'bundles.index', [], 'bundles')->with('success', 'Bundle berhasil ditambahkan.');
    }

    public function edit(Bundle $bundle): View
    {
        $bundle->load(['bundleItems.item']);

        return $this->form($bundle);
    }

    public function update(Request $request, Bundle $bundle): RedirectResponse
    {
        $validated = $this->validated($request, $bundle);
        $payload = $this->payload($request, $validated, $bundle);
        $newImage = null;
        $oldImage = $bundle->image_path;

        try {
            if ($request->hasFile('image')) {
                $newImage = ItemImage::store($request->file('image'));
                $payload['image_path'] = $newImage;
            }

            DB::transaction(function () use ($bundle, $payload, $validated): void {
                $bundle->update($payload);
                $this->syncItems($bundle, $validated);
            });
        } catch (Throwable $exception) {
            ItemImage::delete($newImage);
            report($exception);

            return back()->withInput()->with('error', 'Bundle belum berhasil diperbarui. Periksa data dan gambar lalu coba kembali.');
        }

        if ($newImage && $oldImage && $oldImage !== $newImage) {
            ItemImage::deleteIfUnreferenced($oldImage);
        }

        return AdminTable::redirect($request, 'bundles.index', [], 'bundles')->with('success', 'Bundle berhasil diperbarui.');
    }

    public function destroy(Request $request, Bundle $bundle): RedirectResponse
    {
        $image = $bundle->image_path;

        DB::transaction(function () use ($bundle): void {
            $bundle->bundleItems()->delete();
            $bundle->delete();

            // Lepas referensi gambar pada baris terhapus agar pengecekan
            // "masih dipakai" tidak menghitung baris ini sendiri.
            if ($bundle->image_path !== null) {
                $bundle->forceFill(['image_path' => null])->saveQuietly();
            }
        });

        // Bundle di-soft-delete dan tidak memiliki fitur restore, jadi berkas
        // gambar beserta turunannya ikut dihapus bila tidak dipakai data lain.
        ItemImage::deleteIfUnreferenced($image);

        return AdminTable::redirect($request, 'bundles.index', [], 'bundles')->with('success', 'Bundle berhasil dihapus.');
    }

    private function form(Bundle $bundle): View
    {
        $selectedItems = old('bundle_items', $bundle->exists
            ? $bundle->bundleItems->pluck('item_id')->all()
            : []);

        $selectedQuantities = old('item_quantities', $bundle->exists
            ? $bundle->bundleItems->pluck('quantity', 'item_id')->all()
            : []);

        $existingItemIds = $bundle->exists
            ? $bundle->bundleItems->pluck('item_id')->all()
            : [];

        $items = Item::with('category')
            ->where(function ($query) use ($existingItemIds): void {
                $query->where('is_active', true);
                if (! empty($existingItemIds)) {
                    $query->orWhereIn('id', $existingItemIds);
                }
            })
            ->ordered()
            ->get();

        return view('admin.bundle.form', [
            'bundle' => $bundle,
            'items' => $items,
            'selectedItems' => array_map('intval', (array) $selectedItems),
            'selectedQuantities' => $selectedQuantities,
        ]);
    }

    private function validated(Request $request, ?Bundle $bundle = null): array
    {
        $existingItemIds = $bundle?->exists
            ? $bundle->bundleItems()->pluck('item_id')->all()
            : [];

        $request->merge([
            'bundle_code' => Str::upper((string) Text::singleLine($request->input('bundle_code'))),
            'bundle_name' => Text::singleLine($request->input('bundle_name')),
            'description' => Text::multiline($request->input('description')),
            'package_category' => Text::singleLine($request->input('package_category')),
        ]);

        return $request->validate([
            'bundle_code' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('bundles', 'bundle_code')->ignore($bundle?->id),
            ],
            'bundle_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'package_category' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'rental_duration_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
            'bundle_items' => ['required', 'array', 'min:1'],
            'bundle_items.*' => [
                'integer',
                'distinct',
                Rule::exists('items', 'id')
                    ->whereNull('deleted_at')
                    ->where(function ($query) use ($existingItemIds): void {
                        // Item nonaktif hanya boleh dipertahankan bila memang
                        // sudah menjadi komponen paket ini sebelumnya.
                        $query->where('is_active', true);
                        if ($existingItemIds !== []) {
                            $query->orWhereIn('id', $existingItemIds);
                        }
                    }),
            ],
            'item_quantities' => ['nullable', 'array'],
            'item_quantities.*' => ['nullable', 'integer', 'min:1', 'max:999'],
        ], [
            'bundle_code.required' => 'Kode paket wajib diisi.',
            'bundle_code.unique' => 'Kode paket sudah digunakan.',
            'bundle_code.alpha_dash' => 'Kode paket hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'bundle_name.required' => 'Nama paket wajib diisi.',
            'bundle_items.required' => 'Pilih minimal satu item untuk isi paket.',
            'bundle_items.min' => 'Pilih minimal satu item untuk isi paket.',
            'bundle_items.*.distinct' => 'Item yang sama tidak boleh dipilih lebih dari satu kali.',
            'bundle_items.*.exists' => 'Salah satu item yang dipilih tidak ditemukan.',
            'price.required' => 'Harga paket wajib diisi.',
        ]);
    }

    private function payload(Request $request, array $validated, ?Bundle $bundle = null): array
    {
        return [
            'bundle_code' => $validated['bundle_code'],
            'bundle_name' => $validated['bundle_name'],
            'description' => $validated['description'] ?? null,
            'package_category' => $validated['package_category'] ?? null,
            'price' => $validated['price'],
            'rental_duration_days' => $validated['rental_duration_days'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function syncItems(Bundle $bundle, array $validated): void
    {
        $quantities = (array) ($validated['item_quantities'] ?? []);

        $bundle->bundleItems()->delete();

        foreach ($validated['bundle_items'] as $itemId) {
            $bundle->bundleItems()->create([
                'item_id' => (int) $itemId,
                'quantity' => max(1, (int) ($quantities[$itemId] ?? 1)),
            ]);
        }
    }

}
