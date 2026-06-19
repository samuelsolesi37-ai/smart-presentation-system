<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hymns', function (Blueprint $table) {
            $table->text('verse5')->nullable()->after('verse4');
            $table->text('verse6')->nullable()->after('verse5');
            $table->text('verse7')->nullable()->after('verse6');
            $table->text('verse8')->nullable()->after('verse7');
            $table->text('chorus2')->nullable()->after('chorus');
            $table->text('pre_chorus')->nullable()->after('chorus2');
            $table->string('hymn_number')->nullable()->after('title');
        });
    }

    public function down(): void
    {
        Schema::table('hymns', function (Blueprint $table) {
            $table->dropColumn([
                'verse5', 'verse6', 'verse7', 'verse8',
                'chorus2', 'pre_chorus', 'hymn_number'
            ]);
        });
    }
};