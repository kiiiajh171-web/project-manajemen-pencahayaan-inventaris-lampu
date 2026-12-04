<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Upgrade skema lamps pada database yang sudah berjalan.
     * - code  -> sku (kode SKU produk)
     * - tambah kelvin (suhu warna cahaya)
     * - kategori tidak lagi cascade delete (mencegah lampu ikut terhapus)
     */
    public function up(): void
    {
        if (Schema::hasColumn('lamps', 'code') && ! Schema::hasColumn('lamps', 'sku')) {
            Schema::table('lamps', function (Blueprint $table) {
                $table->renameColumn('code', 'sku');
            });
        }

        Schema::table('lamps', function (Blueprint $table) {
            if (! Schema::hasColumn('lamps', 'sku')) {
                $table->string('sku', 50)->unique()->comment('Kode SKU produk lampu')->first();
            }

            if (! Schema::hasColumn('lamps', 'kelvin')) {
                $table->unsignedInteger('kelvin')->nullable()->comment('Suhu warna cahaya dalam Kelvin')->after('light_color');
            }
        });

        // Index pencarian (abaikan bila sudah ada).
        try {
            Schema::table('lamps', function (Blueprint $table) {
                $table->index(['brand', 'lamp_type'], 'lamps_brand_lamp_type_index');
            });
        } catch (Throwable $e) {
            // Index sudah ada.
        }

        // MySQL: ganti perilaku hapus kategori menjadi RESTRICT.
        if (DB::getDriverName() === 'mysql') {
            try {
                Schema::table('lamps', function (Blueprint $table) {
                    $table->dropForeign(['category_id']);
                });
            } catch (Throwable $e) {
                // Foreign key tidak ditemukan.
            }

            Schema::table('lamps', function (Blueprint $table) {
                $table->foreign('category_id')
                    ->references('id')->on('categories')
                    ->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            try {
                Schema::table('lamps', function (Blueprint $table) {
                    $table->dropForeign(['category_id']);
                });
            } catch (Throwable $e) {
                // Foreign key tidak ditemukan.
            }

            Schema::table('lamps', function (Blueprint $table) {
                $table->foreign('category_id')
                    ->references('id')->on('categories')
                    ->cascadeOnDelete();
            });
        }

        Schema::table('lamps', function (Blueprint $table) {
            if (Schema::hasColumn('lamps', 'kelvin')) {
                $table->dropColumn('kelvin');
            }
        });

        if (Schema::hasColumn('lamps', 'sku') && ! Schema::hasColumn('lamps', 'code')) {
            Schema::table('lamps', function (Blueprint $table) {
                $table->renameColumn('sku', 'code');
            });
        }
    }
};
