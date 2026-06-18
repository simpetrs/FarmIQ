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
        Schema::create('health_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('agri_entity_id')
                ->constrained('agri_entities')
                ->onDelete('cascade');

            $table->enum('type', [
                'disease',
                'treatment',
                'vaccination',
                'fertilization',
                'inspection',
                'death'
            ]);

            $table->string('condition')->nullable();
            $table->text('symptoms')->nullable();

            $table->text('action_taken')->nullable();
            $table->string('product_used')->nullable();

            $table->decimal('dosage', 8, 2)->nullable();
            $table->string('unit')->nullable();

            $table->enum('severity', ['low', 'medium', 'high', 'critical'])
                ->default('low');

            $table->date('record_date');
            $table->date('next_action_date')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('health_records');
    }
};
