<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('playlist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('playlist_id')->constrained('playlists')->onDelete('cascade');
            $table->enum('item_type', ['bible', 'hymn', 'media', 'note']);
            $table->string('item_title');
            $table->text('item_content')->nullable();
            $table->string('item_reference')->nullable();
            $table->string('item_label')->nullable();
            $table->unsignedBigInteger('item_source_id')->nullable();
            $table->integer('order_position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playlist_items');
    }
};