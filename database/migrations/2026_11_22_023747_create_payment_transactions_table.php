<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table): void {
            $table->id();
            $table->string('payment_number')->unique();
            $table->foreignId('sale_id')->unique()->constrained()->cascadeOnDelete();
            $table->enum('method', ['transfer', 'ewallet', 'qris', 'va', 'other']);
            $table->string('provider')->nullable();
            $table->enum('gateway', ['manual', 'midtrans', 'xendit'])->default('manual');
            $table->string('reference')->unique();
            $table->decimal('amount', 14, 2);
            $table->enum('status', ['pending', 'success', 'failed', 'expired'])->default('pending');
            $table->string('checkout_url', 500)->nullable();
            $table->text('instructions')->nullable();
            $table->json('metadata')->nullable();
            $table->json('gateway_payload')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('stock_released_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_note')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['method', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
