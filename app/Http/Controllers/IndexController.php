<?php

namespace App\Http\Controllers;

use App\Models\Bundle;
use App\Models\Category;
use App\Models\Item;
use App\Support\ItemOptions;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function index(): View
    {
        $categories = Category::active()
            ->withCount(['items' => fn ($query) => $query->where('is_active', true)])
            ->ordered()
            ->get();

        $featuredItems = Item::active()
            ->with('category')
            ->ordered()
            ->take(6)
            ->get();

        $featuredBundles = Bundle::active()
            ->with('bundleItems.item')
            ->withCount('bundleItems')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('customer.index', [
            'categories' => $categories,
            'featuredItems' => $featuredItems,
            'featuredBundles' => $featuredBundles,
            'totalItems' => Item::active()->count(),
            'totalBundles' => Bundle::active()->count(),
            'totalCategories' => $categories->count(),
        ]);
    }

    public function catalog(Request $request): View
    {
        return $this->listing($request);
    }

    public function category(Request $request, Category $category): View
    {
        abort_if(! $category->is_active, 404);

        return $this->listing($request, $category);
    }

    public function showItem(Item $item): View
    {
        abort_if(! $item->is_active, 404);

        $item->load([
            'category',
            'itemVariants' => fn ($query) => $query
                ->where('is_active', true)
                ->orderBy('size')
                ->orderBy('color'),
        ]);

        $relatedItems = Item::active()
            ->with('category')
            ->where('category_id', $item->category_id)
            ->whereKeyNot($item->id)
            ->ordered()
            ->take(3)
            ->get();

        return view('customer.item-detail', compact('item', 'relatedItems'));
    }

    public function showBundle(Bundle $bundle): View
    {
        abort_if(! $bundle->is_active, 404);

        $bundle->load([
            'bundleItems.item.category',
        ]);

        $relatedItems = $bundle->bundleItems
            ->map(fn ($bundleItem) => $bundleItem->item)
            ->filter()
            ->values();

        return view('customer.bundle-detail', compact('bundle', 'relatedItems'));
    }

    private function listing(Request $request, ?Category $activeCategory = null): View
    {
        $categories = Category::active()
            ->withCount(['items' => fn ($query) => $query->where('is_active', true)])
            ->ordered()
            ->get();

        $typeOptions = ItemOptions::types();
        $type = ItemOptions::canonicalType($request->query('type'), true);
        $keyword = trim((string) $request->query('q', ''));

        $query = Item::query()
            ->with('category')
            ->where('is_active', true)
            ->when($activeCategory, fn ($builder) => $builder->where('category_id', $activeCategory->id))
            ->when($type, fn ($builder) => $builder->where('item_type', $type))
            ->when($keyword !== '', function ($builder) use ($keyword): void {
                $builder->where(function ($sub) use ($keyword): void {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhere('adat_category', 'like', "%{$keyword}%");
                });
            });

        match ($request->query('sort')) {
            'price_low' => $query->orderBy('price')->orderBy('name'),
            'price_high' => $query->orderByDesc('price')->orderBy('name'),
            'name_asc' => $query->orderBy('name'),
            default => $query->ordered(),
        };

        $items = $query->paginate(12)->withQueryString();

        return view('customer.catalog', [
            'items' => $items,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'typeOptions' => $typeOptions,
            'totalItems' => $items->total(),
        ]);
    }
}
