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
            $table->text('description');
            $table->enum('type', ['flat', 'apartament', 'penthouse', 'studio', 'house']);
            $table->enum('operation', ['rent', 'sale']);
            $table->decimal('price', 10, 2);
            $table->integer('bedrooms');
            $table->integer('bathrooms');
            $table->integer('surface');
            $table->string('city');
            $table->string('neighborhood')->nullable();
            $table->string('address');
            $table->boolean('garage')->default(false);
            $table->boolean('elevator')->default(false);
            $table->boolean('terrace')->default(false);
            $table->boolean('furnished')->default(false);
            $table->year('year_built')->nullable();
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
