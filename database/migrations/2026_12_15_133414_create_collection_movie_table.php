<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collection_movie', function (Blueprint $table) {
            $table->foreignId('collection_id')->constrained('collection')->cascadeOnDelete();
            $table->foreignId('movie_id')->constrained('movies')->cascadeOnDelete();
            $table->primary(['collection_id', 'movie_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_movie');
    }
};