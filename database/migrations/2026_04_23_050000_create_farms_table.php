<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farms', function (Blueprint $table) {
            $table->id();

            // 👤 Owner
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // 🌿 Farm Info
            $table->string('name');
            $table->string('location')->nullable();
            $table->string('type')->nullable(); // crop, poultry, mixed
            $table->decimal('size', 10, 2)->nullable();
            $table->string('unit_measure')->nullable(); // acres, hectares

            // 📊 Status
            $table->string('status')->default('Active');

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farms');
    }
};
