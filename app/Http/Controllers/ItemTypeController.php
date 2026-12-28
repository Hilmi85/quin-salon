<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemType;
use App\Support\AdminTable;
use App\Support\ItemOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ItemTypeController extends Controller
{
    public function index(Request $request): View
    {
        $search = AdminTable::search($request);
        $status = $request->query('is_active');

        $itemTypes = ItemType::withCount('items')
            ->when($search, function ($query, string $search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, ['0', '1'], true), function ($query) use ($status): void {
                $query->where('is_active', (bool) (int) $status);
            })
            ->ordered()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();

        return view('admin.item-type.index', [
            'itemTypes' => $itemTypes,
        ]);
    }

    public function create(): View
    {
        $itemType = new ItemType([
            'is_active' => true,
            'sort_order' => (int) ItemType::max('sort_order') + 1,
        ]);

        return view('admin.item-type.form', compact('itemType'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        ItemType::create($validated);

        return redirect()->route('item-types.index')->with('success', 'Jenis berhasil ditambahkan.');
    }

    public function edit(ItemType $itemType): View
    {
        return view('admin.item-type.form', compact('itemType'));
    }

    public function update(Request $request, ItemType $itemType): RedirectResponse
    {
        $validated = $this->validated($request, $itemType);
        $oldSlug = $itemType->slug;

        DB::transaction(function () use ($itemType, $validated, $oldSlug): void {
            $itemType->update($validated);

            if ($oldSlug !== $validated['slug']) {
                // Item menyimpan slug jenis, jadi ikut pindahkan saat slug diubah.
                Item::withTrashed()
                    ->where('item_type', $oldSlug)
                    ->update(['item_type' => $validated['slug']]);
            }
        });

        return redirect()->route('item-types.index')->with('success', 'Jenis berhasil diperbarui.');
    }

    public function destroy(ItemType $itemType): RedirectResponse
    {
        if ($itemType->items()->withTrashed()->exists()) {
            return redirect()
                ->route('item-types.index')
                ->with('error', 'Jenis tidak dapat dihapus karena masih digunakan item. Pindahkan atau hapus item terlebih dahulu.');
        }

        $itemType->delete();

        return redirect()->route('item-types.index')->with('success', 'Jenis berhasil dihapus.');
    }

    private function validated(Request $request, ?ItemType $itemType = null): array
    {
        $name = $this->cleanText($request->input('name'));
        $slugInput = (string) ($this->cleanText($request->input('slug')) ?: $name);

        // Pertahankan slug bawaan (mis. jasa_rias) agar kode sistem tetap konsisten.
        $slug = $itemType && $slugInput === $itemType->slug
            ? $itemType->slug
            : Str::slug($slugInput);

        $request->merge([
            'name' => $name,
            'slug' => $slug,
            'description' => $this->cleanText($request->input('description')),
        ]);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('item_types', 'name')->ignore($itemType?->id),
            ],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('item_types', 'slug')->ignore($itemType?->id),
            ],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'name.unique' => 'Nama jenis sudah digunakan.',
            'slug.unique' => 'Slug sudah digunakan jenis lain.',
            'slug.required' => 'Nama jenis wajib diisi agar slug dapat dibuat.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        return $validated;
    }

    private function cleanText(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = preg_replace('/\s+/u', ' ', trim((string) $value));

        return $value === '' ? null : $value;
    }
}
