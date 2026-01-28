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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            
            // Localisation
            $table->string('city');
            $table->string('neighborhood');
            $table->string('university_proximity')->nullable();

            // Type
            $table->string('type'); // chambre, studio, appartement
            $table->integer('rooms')->default(1);
            $table->string('bathroom_type'); // privée, partagée
            $table->boolean('has_garage')->default(false);
            $table->boolean('is_furnished')->default(false);

            // Financials
            $table->decimal('monthly_rent', 10, 2);
            $table->integer('months_advance');
            $table->decimal('deposit_amount', 10, 2)->nullable();
            
            // Admin control
            $table->decimal('public_price', 10, 2)->nullable();
            $table->string('status')->default('pending'); // pending, published, reserved, rented, refused

            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Owner/Agent
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
