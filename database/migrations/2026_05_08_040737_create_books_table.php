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

            // relation ke categories
            $table->foreignId('category_id')
                ->constrained()
                ->cascadeOnDelete();

            // book info
            $table->string('title');
            $table->string('author');
            $table->string('isbn')->unique();

            $table->string('publisher')->nullable();
            $table->year('year')->nullable();
            $table->text('description')->nullable();

            // stock
            $table->integer('stock')->default(1);
            $table->integer('available')->default(1);

            $table->string('location')->nullable();
            $table->decimal('price', 10, 2)->nullable();

            // cover image
            $table->string('cover')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
