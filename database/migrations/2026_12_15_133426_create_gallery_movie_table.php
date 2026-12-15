<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_movie', function (Blueprint $table) {
            $table->foreignId('gallery_id')->constrained('gallery')->cascadeOnDelete();
            $table->foreignId('movie_id')->constrained('movies')->cascadeOnDelete();
            $table->primary(['gallery_id', 'movie_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_movie');
    }
};
