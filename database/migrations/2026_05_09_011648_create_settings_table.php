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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // General Settings
            $table->string('library_name')->default('LibraryMS');
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->text('address')->nullable();

            // Borrowing Settings
            $table->integer('borrow_duration')->default(14);
            $table->integer('max_books')->default(5);

            // Fine Settings
            $table->decimal('fine_per_day', 10, 2)->default(5000);
            $table->decimal('max_fine', 10, 2)->default(50000);

            // Suspend Settings
            $table->boolean('auto_suspend')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
