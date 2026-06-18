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
        Schema::create('agri_entities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('farm_id')->constrained()->onDelete('cascade');

            $table->enum('type', ['animal', 'bird', 'plant']);

            $table->string('name'); // Cow-001, Chicken Batch A, Maize Field 1

            $table->string('species')->nullable(); // cow, goat, maize, chicken
            $table->string('variety')->nullable();

            $table->date('date_acquired')->nullable();

            $table->enum('status', [
                'healthy',
                'sick',
                'diseased',
                'quarantined',
                'harvested',
                'dead'
            ])->default('healthy');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agri_entities');
    }
};
