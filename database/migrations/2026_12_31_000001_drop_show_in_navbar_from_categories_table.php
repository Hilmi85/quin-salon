<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'show_in_navbar')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropColumn('show_in_navbar');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('categories') && ! Schema::hasColumn('categories', 'show_in_navbar')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->boolean('show_in_navbar')->default(true);
            });
        }
    }
};
