<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration untuk membuat tabel categories, products, transactions
 * Menerapkan: Tipe data yang sesuai di database (poin d & k)
 */
return new class extends Migration
{
    /**
     * Jalankan migration
     *
     * @return void
     */
    public function up(): void
    {
        // ==========================================
        // TABEL USERS - Tambah kolom role & status
        // ==========================================
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'staff'])->default('staff')->after('email');
            $table->boolean('is_active')->default(true)->after('role');
            $table->string('phone', 20)->nullable()->after('is_active');
            $table->string('avatar')->nullable()->after('phone');
            $table->softDeletes();
        });

        // ==========================================
        // TABEL CATEGORIES
        // ==========================================
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('code', 20)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indeks untuk performa query
            $table->index('is_active');
        });

        // ==========================================
        // TABEL PRODUCTS
        // ==========================================
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->onDelete('restrict');   // Hindari hapus kategori yg masih ada produk
            $table->string('name', 150);
            $table->string('sku', 50)->unique();
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2)->default(0);   // float (poin d)
            $table->integer('stock')->default(0);            // integer (poin d)
            $table->integer('min_stock')->default(5);        // integer
            $table->string('unit', 20)->default('pcs');
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);     // boolean (poin d)
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indeks untuk performa query
            $table->index(['category_id', 'is_active']);
            $table->index('stock');
        });

        // ==========================================
        // TABEL TRANSACTIONS
        // ==========================================
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('restrict');
            $table->foreignId('product_id')
                  ->constrained('products')
                  ->onDelete('restrict');
            $table->enum('type', ['in', 'out']);             // enum (poin d)
            $table->integer('quantity');
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('total_price', 14, 2)->default(0);
            $table->string('reference_no', 50)->unique();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            // Indeks
            $table->index(['type', 'created_at']);
            $table->index('product_id');
        });
    }

    /**
     * Rollback migration
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active', 'phone', 'avatar', 'deleted_at']);
        });
    }
};
