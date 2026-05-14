<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('order_id')->unique();

            $table->string('plan')->default('vip');

            $table->integer('amount')->default(89000);

            $table->string('payment_status')->default('pending');
            $table->string('payment_type')->nullable();
            $table->string('transaction_id')->nullable();

            $table->string('snap_token')->nullable();
            $table->string('snap_redirect_url')->nullable();

            $table->json('midtrans_response')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_transactions');
    }
};
