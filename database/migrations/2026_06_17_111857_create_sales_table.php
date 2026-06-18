<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {

            $table->id();

            /*
            |-----------------------------
            | RELATIONSHIPS
            |-----------------------------
            */

            // Customer making purchase
            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            // Farm where product originates (optional ERP tracking)
            $table->foreignId('farm_id')
                ->nullable()
                ->constrained('farms')
                ->nullOnDelete();

            // Inventory item sold (IMPORTANT for stock deduction)
            $table->foreignId('inventory_id')
                ->nullable()
                ->constrained('inventories')
                ->nullOnDelete();

            /*
            |-----------------------------
            | PRODUCT SNAPSHOT
            | (keeps history even if inventory changes)
            |-----------------------------
            */
            $table->string('product_name');

            /*
            |-----------------------------
            | TRANSACTION DATA
            |-----------------------------
            */
            $table->integer('quantity');

            $table->decimal('unit_price', 12, 2);

            $table->decimal('total_amount', 12, 2);

            $table->date('sale_date');

            /*
            |-----------------------------
            | PAYMENT STATUS
            |-----------------------------
            */
            $table->enum('payment_status', [
                'Paid',
                'Pending',
                'Cancelled'
            ])->default('Pending');

            /*
            |-----------------------------
            | EXTRA NOTES
            |-----------------------------
            */
            $table->text('notes')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};