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
        Schema::create('customers', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('user_id');

            $table->string('name');

            $table->string('phone')->nullable();

            $table->string('email')->nullable();

            $table->string('location')->nullable();

            $table->enum('customer_type', [
                'Retail',
                'Wholesale',
                'Distributor',
                'Export'
            ])->default('Retail');

            $table->enum('status', [
                'Active',
                'Inactive'
            ])->default('Active');

            $table->text('notes')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};