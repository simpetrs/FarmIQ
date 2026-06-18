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
        Schema::create('inputs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('farm_id')->nullable()->constrained()->onDelete('cascade');

            $table->string('name'); // e.g. maize seed, fertilizer
            $table->string('type'); // feed, seed, fertilizer, medicine

            $table->string('unit')->nullable(); // kg, bags, liters
            $table->decimal('quantity', 10, 2)->default(0);

            $table->decimal('unit_cost', 10, 2)->default(0);
            $table->decimal('total_cost', 10, 2)->nullable();

            $table->date('purchase_date')->nullable();

            $table->text('supplier')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inputs');
    }
};
