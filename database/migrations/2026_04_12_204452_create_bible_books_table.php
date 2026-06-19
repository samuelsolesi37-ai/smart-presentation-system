<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bible_books', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('testament', ['Old', 'New']);
            $table->integer('book_order');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bible_books');
    }
};