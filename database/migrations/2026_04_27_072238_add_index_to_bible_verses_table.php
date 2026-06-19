<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bible_verses', function (Blueprint $table) {
            $table->index(['bible_book_id', 'version', 'chapter'], 'bible_verses_search_index');
        });
    }

    public function down(): void
    {
        Schema::table('bible_verses', function (Blueprint $table) {
            $table->dropIndex('bible_verses_search_index');
        });
    }
};