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
        Schema::create('units', function (Blueprint $table) {

            // 🔑 Primary Key
            $table->id();

            // 🌍 Farm Link
            $table->foreignId('farm_id')->constrained()->onDelete('cascade');

            // 🏷️ Basic Identification
            $table->string('name');                 // e.g Broiler Batch A
            $table->string('type');                 // poultry, crop, dairy
            $table->string('category')->nullable(); // broiler, layers, maize

            // 📍 Operational Details
            $table->string('location')->nullable();
            $table->string('manager')->nullable();

            // 📊 Capacity / Size
            $table->decimal('size', 10, 2)->nullable();   // acres or capacity
            $table->string('unit_measure')->nullable();   // acres, birds, cows
            $table->integer('quantity')->nullable();      // total units (birds, animals, etc.)

            // 📅 Timeline
            $table->date('start_date');
            $table->date('expected_end_date')->nullable();

            // 💰 Financials
            $table->decimal('budget', 12, 2)->nullable();

            // ⚙️ Status & Notes
            $table->string('status')->default('Active'); // Active, Closed
            $table->text('notes')->nullable();

            // ⏱️ System Fields
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};