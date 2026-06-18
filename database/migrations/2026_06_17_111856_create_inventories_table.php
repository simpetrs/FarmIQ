<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {

            $table->id();

            // BASIC
            $table->string('name');
            $table->string('category');

            // STOCK
            $table->integer('quantity')->default(0);
            $table->string('unit')->nullable();

            // COSTING
            $table->decimal('unit_price', 12, 2)->default(0);

            // ALERTS
            $table->integer('minimum_stock')->default(10);

            // EXPIRY
            $table->date('expiry_date')->nullable();

            // RELATION (IMPORTANT)
            $table->foreignId('supplier_id')
                ->constrained('suppliers')
                ->cascadeOnDelete();

            // STATUS
            $table->enum('status', [
                'active',
                'inactive',
                'expired',
                'out_of_stock'
            ])->default('active');

            $table->text('description')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};