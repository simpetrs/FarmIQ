<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('growths', function (Blueprint $table) {
            $table->id();

            $table->foreignId('agri_entity_id')
                ->constrained('agri_entities')
                ->onDelete('cascade');

            // CORE DATA
            $table->string('metric');
            $table->decimal('value', 10, 2);
            $table->string('unit')->nullable();

            // GROWTH CONTEXT
            $table->string('growth_stage')->nullable();
            $table->integer('day_of_cycle')->nullable();

            // OPTIONAL ENVIRONMENT
            $table->decimal('temperature', 5, 2)->nullable();
            $table->decimal('humidity', 5, 2)->nullable();

            // NOTES
            $table->text('notes')->nullable();

            $table->date('record_date');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growths');
    }
};