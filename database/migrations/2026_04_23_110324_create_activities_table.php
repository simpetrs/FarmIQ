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
        Schema::create('activities', function (Blueprint $table) {

        $table->id();

        $table->foreignId('farm_id')->constrained()->onDelete('cascade');
        $table->foreignId('unit_id')->constrained()->onDelete('cascade');
        $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

        // CORE
        $table->string('type');
        $table->string('category')->nullable();
        $table->text('description')->nullable();

        // STATUS FLOW
        $table->string('status')->default('planned');
        $table->string('priority')->default('medium'); // NEW

        // OPERATIONS
        $table->string('location')->nullable(); // NEW
        $table->string('assigned_to')->nullable(); // NEW

        // OUTPUT
        $table->decimal('quantity', 12, 2)->nullable();
        $table->string('unit_of_measure')->nullable();

        // COST BREAKDOWN
        $table->decimal('labor_cost', 12, 2)->nullable();
        $table->decimal('material_cost', 12, 2)->nullable();
        $table->decimal('total_cost', 12, 2)->nullable();

        // TIMING
        $table->date('activity_date');
        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();
        $table->date('completed_at')->nullable(); // NEW
        $table->integer('duration_minutes')->nullable(); // NEW

        $table->string('reference_code')->nullable();

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
