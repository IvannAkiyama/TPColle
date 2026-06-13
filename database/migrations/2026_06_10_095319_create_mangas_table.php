<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mangas', function (Blueprint $blueprint) {
            $blueprint->id(); 
            $blueprint->text('titre');
            $blueprint->text('couverture'); 
            $blueprint->double('prix'); 
            $blueprint->foreignId('genre_id')->constrained()->onDelete('cascade');
            $blueprint->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mangas');
    }
};