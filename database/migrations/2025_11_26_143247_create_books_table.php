<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('isbn')->unique();
            $table->string('category');
            $table->integer('quantity');
            $table->decimal('price', 8, 2);
            $table->year('publication_year');
            $table->string('publisher')->nullable();
            $table->string('language')->default('English');
            $table->integer('pages')->nullable();
            $table->text('description')->nullable();
            $table->string('edition')->nullable();
            $table->string('format')->default('Paperback');
            $table->string('condition')->default('New');
            $table->string('shelf_location')->nullable();
            $table->integer('available_copies')->default(0);
            $table->integer('total_copies')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};