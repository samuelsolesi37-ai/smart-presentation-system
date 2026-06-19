<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('live_display', function (Blueprint $table) {
            $table->text('headline')->nullable()->after('is_live');
            $table->boolean('headline_visible')->default(false)->after('headline');
            $table->string('headline_color')->default('#ffffff')->after('headline_visible');
            $table->string('headline_bg')->default('rgba(0,0,0,0.6)')->after('headline_color');
        });
    }

    public function down(): void
    {
        Schema::table('live_display', function (Blueprint $table) {
            $table->dropColumn([
                'headline', 'headline_visible',
                'headline_color', 'headline_bg'
            ]);
        });
    }
};