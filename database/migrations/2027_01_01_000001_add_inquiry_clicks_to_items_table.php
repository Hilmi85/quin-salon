<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->unsignedBigInteger('inquiry_clicks')->default(0)->after('sort_order');
            $table->index('inquiry_clicks');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropIndex(['inquiry_clicks']);
            $table->dropColumn('inquiry_clicks');
        });
    }
};
