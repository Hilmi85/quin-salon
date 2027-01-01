<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class ItemInquiryController extends Controller
{
    /**
     * Catat klik "kirim pesan ke admin" untuk item yang tampil di publik.
     */
    public function store(Item $item): Response
    {
        $item->loadMissing('category');

        abort_unless($item->is_active && $item->category?->is_active, 404);

        DB::table('items')
            ->where('id', $item->getKey())
            ->increment('inquiry_clicks');

        return response()->noContent();
    }
}
