<?php

namespace App\Http\Controllers;

use App\Models\Bundle;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemVariant;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'categories_active' => Category::where('is_active', true)->count(),
            'categories_total' => Category::count(),
            'items_active' => Item::where('is_active', true)->count(),
            'items_total' => Item::count(),
            'bundles_active' => Bundle::where('is_active', true)->count(),
            'bundles_total' => Bundle::count(),
            'variants_total' => ItemVariant::count(),
            'variants_stock' => (int) ItemVariant::sum('stock'),
        ];

        $recentItems = Item::with('category')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $recentBundles = Bundle::withCount('bundleItems')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $categoryBreakdown = Category::withCount('items')
            ->ordered()
            ->get();

        $whatsappNumber = Setting::get('whatsapp_number');

        return view('admin.dashboard', compact(
            'stats',
            'recentItems',
            'recentBundles',
            'categoryBreakdown',
            'whatsappNumber',
        ));
    }
}
