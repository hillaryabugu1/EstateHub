<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            // Property owner
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Property information
            $table->string('title');
            $table->string('slug')->unique();

            $table->string('property_type');
            $table->string('listing_type')->nullable();

            $table->decimal('price', 15, 2);

            $table->text('description');

            // Location
            $table->string('location');
            $table->string('city')->nullable();
            $table->string('state')->nullable();

            $table->string('phone_number');

            // Property features
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->integer('toilets')->nullable();

            $table->integer('land_size')->nullable();
            $table->string('land_size_unit')->nullable();

            // Main property image
            $table->string('thumbnail')->nullable();

            // Approval status
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'suspended'
            ])->default('pending');

            $table->text('rejection_reason')->nullable();

            // Approval tracking
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};