<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemVariant;
use App\Support\AdminTable;
use App\Support\ItemOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ItemVariantController extends Controller
{
    public function index(Request $request): View
    {
        $search = AdminTable::search($request);
        $itemId = $request->integer('item_id');
        $status = $request->query('is_active');

        $variants = ItemVariant::with('item.category')
            ->when($search, function ($query, string $search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('sku_code', 'like', "%{$search}%")
                        ->orWhere('size', 'like', "%{$search}%")
                        ->orWhere('color', 'like', "%{$search}%")
                        ->orWhereHas('item', fn ($itemQuery) => $itemQuery
                            ->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($itemId > 0, fn ($query) => $query->where('item_id', $itemId))
            ->when(in_array($status, ['0', '1'], true), fn ($query) => $query->where('is_active', (bool) (int) $status))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();

        return view('admin.item-variant.index', [
            'variants' => $variants,
            'items' => $this->selectableItems(),
        ]);
    }

    public function create(): View
    {
        $itemVariant = new ItemVariant(['is_active' => true, 'stock' => 0, 'price' => 0]);

        return view('admin.item-variant.form', [
            'itemVariant' => $itemVariant,
            'items' => $this->selectableItems(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $this->ensureUniqueVariant($validated);
        $validated['sku_code'] = $validated['sku_code'] ?: $this->generateSkuCode($validated);

        ItemVariant::create($validated);

        return redirect()->route('item-variants.index')->with('success', 'Varian item berhasil ditambahkan.');
    }

    public function edit(ItemVariant $itemVariant): View
    {
        return view('admin.item-variant.form', [
            'itemVariant' => $itemVariant,
            'items' => $this->selectableItems($itemVariant->item_id),
        ]);
    }

    public function update(Request $request, ItemVariant $itemVariant): RedirectResponse
    {
        $validated = $this->validated($request);
        $this->ensureUniqueVariant($validated, $itemVariant->id);
        $validated['sku_code'] = $validated['sku_code']
            ?: ($itemVariant->sku_code ?: $this->generateSkuCode($validated, $itemVariant->id));

        $itemVariant->update($validated);

        return redirect()->route('item-variants.index')->with('success', 'Varian item berhasil diperbarui.');
    }

    public function destroy(ItemVariant $itemVariant): RedirectResponse
    {
        $itemVariant->delete();

        return redirect()->route('item-variants.index')->with('success', 'Varian item berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'sku_code' => ['nullable', 'string', 'max:100'],
            'size' => ['nullable', 'string', 'max:50'],
            'color' => ['nullable', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stock' => ['required', 'integer', 'min:0', 'max:999999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['size'] = $this->cleanText($validated['size'] ?? null);
        $validated['color'] = $this->cleanText($validated['color'] ?? null);
        $validated['sku_code'] = $this->cleanText($validated['sku_code'] ?? null);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }

    private function ensureUniqueVariant(array $data, ?int $ignoreId = null): void
    {
        $exists = ItemVariant::query()
            ->where('item_id', $data['item_id'])
            ->whereRaw('LOWER(COALESCE(size, "")) = ?', [Str::lower((string) ($data['size'] ?? ''))])
            ->whereRaw('LOWER(COALESCE(color, "")) = ?', [Str::lower((string) ($data['color'] ?? ''))])
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'size' => 'Varian dengan item, ukuran, dan warna tersebut sudah tersedia.',
            ]);
        }
    }

    private function generateSkuCode(array $data, ?int $ignoreId = null): string
    {
        $item = Item::find($data['item_id']);

        $base = collect(['VAR', $item?->name, $data['size'] ?? null, $data['color'] ?? null])
            ->filter(fn ($value) => filled($value))
            ->map(fn ($value) => Str::upper(Str::slug((string) $value, '-')))
            ->implode('-');

        $base = Str::limit($base ?: 'VARIANT', 70, '');
        $sku = $base;
        $counter = 1;

        while (ItemVariant::where('sku_code', $sku)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->exists()) {
            $sku = $base.'-'.$counter;
            $counter++;
        }

        return $sku;
    }

    private function selectableItems(?int $currentItemId = null)
    {
        return Item::with('category')
            ->where(function ($query) use ($currentItemId): void {
                $query->where('is_active', true);

                if ($currentItemId) {
                    $query->orWhere('id', $currentItemId);
                }
            })
            ->where(function ($query) use ($currentItemId): void {
                $query->whereIn('item_type', [
                    ItemOptions::TYPE_CLOTHING,
                    ItemOptions::TYPE_ACCESSORY,
                ]);

                if ($currentItemId) {
                    $query->orWhere('id', $currentItemId);
                }
            })
            ->orderBy('name')
            ->get();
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
