<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemType;
use App\Support\ItemOptions;
use App\Support\QueryString;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TreatmentController extends Controller
{
    public function index(Request $request): View
    {
        $category = Category::active()->where('slug', Category::SLUG_TREATMENT)->first();

        $baseQuery = Item::query()
            ->where('is_active', true)
            ->whereHas('category', function ($query): void {
                $query->where('slug', Category::SLUG_TREATMENT)->where('is_active', true);
            });

        $activeType = null;
        $requestedType = QueryString::string($request, 'jenis');

        if ($requestedType === '') {
            $requestedType = QueryString::string($request, 'type');
        }

        if ($requestedType !== '') {
            $canonical = ItemOptions::canonicalType($requestedType, true);

            if ($canonical !== null && ItemType::query()->where('slug', $canonical)->exists()) {
                $activeType = $canonical;
            }
        }

        $typeCounts = (clone $baseQuery)
            ->selectRaw('item_type, COUNT(*) as total')
            ->groupBy('item_type')
            ->pluck('total', 'item_type');

        $treatmentTypes = ItemType::query()
            ->whereIn('slug', $typeCounts->keys()->all())
            ->ordered()
            ->get()
            ->map(fn (ItemType $type): array => [
                'slug' => $type->slug,
                'name' => $type->name,
                'count' => (int) ($typeCounts[$type->slug] ?? 0),
            ])
            ->values();

        $items = (clone $baseQuery)
            ->with(['category', 'itemType'])
            ->when($activeType, fn ($query) => $query->where('item_type', $activeType))
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        return view('customer.layanan-perawatan', [
            'category' => $category,
            'items' => $items,
            'treatmentTypes' => $treatmentTypes,
            'activeType' => $activeType,
            'totalItems' => $items->total(),
        ]);
    }

    public function show(Item $item): View
    {
        $item->load(['category', 'itemType']);

        abort_if(! $item->is_active, 404);
        abort_if(
            ! $item->category
                || ! $item->category->is_active
                || $item->category->slug !== Category::SLUG_TREATMENT,
            404
        );

        return view('customer.layanan-perawatan-detail', compact('item'));
    }
}
