<?php

namespace App\Http\Controllers;

use App\Models\Bundle;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class BundleInquiryController extends Controller
{
    /**
     * Catat klik "tanya paket" untuk paket yang tampil di publik.
     */
    public function store(Bundle $bundle): Response
    {
        abort_unless($bundle->is_active, 404);

        DB::table('bundles')
            ->where('id', $bundle->getKey())
            ->increment('inquiry_clicks');

        return response()->noContent();
    }
}
