<?php

namespace App\Http\Controllers;

use App\Models\Bundle;
use App\Models\Category;
use App\Models\Item;
use App\Support\ItemOptions;
use App\Support\QueryString;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IndexController extends Controller
{
    /**
     * Halaman katalog per kelompok: pakaian (adat + karnaval), aksesoris, dan rias.
     */
    public const CATALOG_GROUPS = [
        'pakaian' => [
            'label' => 'Pakaian Adat & Karnaval',
            'description' => 'Koleksi pakaian adat dan kostum karnaval untuk pernikahan, lamaran, wisuda, acara budaya, panggung, parade, dan lomba.',
            'slugs' => ['baju-adat', 'baju-karnaval'],
        ],
        'aksesoris' => [
            'label' => 'Aksesoris',
            'description' => 'Siger, selendang, bros, dan pelengkap penampilan lainnya.',
            'slugs' => ['aksesoris'],
        ],
        'rias' => [
            'label' => 'Jasa Rias',
            'description' => 'Layanan rias pengantin, wisuda, dan acara spesial.',
            'slugs' => ['jasa-rias'],
        ],
        'skincare' => [
            'label' => 'L2 Skincare',
            'description' => 'Pilihan produk dan perawatan L2 Skincare untuk melengkapi rutinitas kecantikan Anda.',
            'slugs' => ['l2-skincare'],
        ],
    ];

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

    public function catalogGroup(Request $request, string $group): View
    {
        abort_unless(array_key_exists($group, self::CATALOG_GROUPS), 404);

        return $this->listing($request, null, $group);
    }

    public function showItem(Item $item): View
    {
        abort_if(! $item->is_active, 404);

        $item->load(['category']);

        // Blok "item terkait" pada view sedang dinonaktifkan; jangan jalankan
        // query tambahan yang hasilnya tidak dipakai.
        return view('customer.item-detail', compact('item'));
    }

    public function bundles(Request $request): View
    {
        $keyword = QueryString::string($request, 'q');
        $sort = QueryString::string($request, 'sort');
        $packageCategory = QueryString::string($request, 'kategori');

        $packageCategories = Bundle::active()
            ->whereNotNull('package_category')
            ->where('package_category', '!=', '')
            ->distinct()
            ->orderBy('package_category')
            ->pluck('package_category');

        $query = Bundle::query()
            ->with('bundleItems.item')
            ->withCount('bundleItems')
            ->where('is_active', true)
            ->when($packageCategory !== '', fn ($builder) => $builder->where('package_category', $packageCategory))
            ->when($keyword !== '', function ($builder) use ($keyword): void {
                $builder->where(function ($sub) use ($keyword): void {
                    $sub->where('bundle_name', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhere('package_category', 'like', "%{$keyword}%")
                        ->orWhereHas('bundleItems.item', fn ($itemQuery) => $itemQuery->where('name', 'like', "%{$keyword}%"));
                });
            });

        match ($sort) {
            'price_low' => $query->orderBy('price')->orderBy('bundle_name'),
            'price_high' => $query->orderByDesc('price')->orderBy('bundle_name'),
            'name_asc' => $query->orderBy('bundle_name'),
            default => $query->orderByDesc('created_at')->orderByDesc('id'),
        };

        $bundles = $query->paginate(9)->withQueryString();

        return view('customer.bundles', [
            'bundles' => $bundles,
            'packageCategories' => $packageCategories,
            'activePackageCategory' => $packageCategory,
            'keyword' => $keyword,
            'sort' => $sort,
            'totalBundles' => $bundles->total(),
        ]);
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

    public function contact(): View
    {
        return view('customer.contact');
    }

    private function listing(Request $request, ?Category $activeCategory = null, ?string $catalogGroup = null): View
    {
        $categories = Category::active()
            ->withCount(['items' => fn ($query) => $query->where('is_active', true)])
            ->ordered()
            ->get();

        $catalogGroups = collect(self::CATALOG_GROUPS)->map(function (array $group, string $key) use ($categories): array {
            return [
                'key' => $key,
                'label' => $group['label'],
                'description' => $group['description'],
                'route' => 'catalog.' . $key,
                'count' => (int) $categories->whereIn('slug', $group['slugs'])->sum('items_count'),
            ];
        })->values();

        $typeOptions = ItemOptions::types();
        $type = ItemOptions::canonicalType($request->query('type'), true);
        $keyword = QueryString::string($request, 'q');
        $sort = QueryString::string($request, 'sort');

        $query = Item::query()
            ->with('category')
            ->where('is_active', true)
            ->when($activeCategory, fn ($builder) => $builder->where('category_id', $activeCategory->id))
            ->when($catalogGroup, fn ($builder) => $builder->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery
                    ->whereIn('slug', self::CATALOG_GROUPS[$catalogGroup]['slugs'])
                    ->where('is_active', true)
            ))
            ->when($type, fn ($builder) => $builder->where('item_type', $type))
            ->when($keyword !== '', function ($builder) use ($keyword): void {
                $builder->where(function ($sub) use ($keyword): void {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhere('adat_category', 'like', "%{$keyword}%");
                });
            });

        match ($sort) {
            'price_low' => $query->orderBy('price')->orderBy('name'),
            'price_high' => $query->orderByDesc('price')->orderBy('name'),
            'name_asc' => $query->orderBy('name'),
            default => $query->ordered(),
        };

        $items = $query->paginate(12)->withQueryString();

        return view('customer.catalog', [
            'items' => $items,
            'categories' => $categories,
            'catalogGroups' => $catalogGroups,
            'catalogGroup' => $catalogGroup,
            'activeCategory' => $activeCategory,
            'typeOptions' => $typeOptions,
            'totalItems' => $items->total(),
        ]);
    }
}
