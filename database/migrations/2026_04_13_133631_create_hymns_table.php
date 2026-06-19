<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hymns', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author')->nullable();
            $table->string('category')->default('Worship');
            $table->text('verse1')->nullable();
            $table->text('verse2')->nullable();
            $table->text('verse3')->nullable();
            $table->text('verse4')->nullable();
            $table->text('chorus')->nullable();
            $table->text('bridge')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hymns');
    }
};