<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_display', function (Blueprint $table) {
            $table->id();
            $table->enum('content_type', ['bible', 'hymn', 'media', 'blank'])->default('blank');
            $table->text('content_main')->nullable();
            $table->string('content_reference')->nullable();
            $table->string('content_label')->nullable();
            $table->unsignedBigInteger('media_background_id')->nullable();
            $table->boolean('is_live')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_display');
    }
};