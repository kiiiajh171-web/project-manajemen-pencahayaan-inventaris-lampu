<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lamps', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 50)->unique()->comment('Kode SKU produk lampu');
            $table->string('name', 150);
            $table->string('brand', 100);
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->string('lamp_type', 100)->nullable();
            $table->unsignedInteger('watt')->default(0);
            $table->string('light_color', 100)->nullable();
            $table->unsignedInteger('kelvin')->nullable()->comment('Suhu warna cahaya dalam Kelvin');
            $table->decimal('purchase_price', 14, 2)->default(0);
            $table->decimal('selling_price', 14, 2)->default(0);
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('minimum_stock')->default(5);
            $table->string('unit', 20)->default('pcs');
            $table->string('photo')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['brand', 'lamp_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lamps');
    }
};
