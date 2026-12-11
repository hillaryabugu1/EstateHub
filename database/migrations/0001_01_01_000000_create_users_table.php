<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // User information
            $table->string('name');
            $table->string('username')->unique()->nullable();
            $table->string('email')->unique();
            $table->string('phone')->nullable();

            // Authentication
            $table->string('password');
            $table->rememberToken();

            // User role and account status
            $table->string('role')->default('user');
            $table->string('status')->default('active');

            // Wallet balance
            $table->decimal('balance', 15, 2)->default(0.00);

            // Login tracking
            $table->timestamp('last_login_at')->nullable();

            // Email verification
            $table->timestamp('email_verified_at')->nullable();

            // Timestamps
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
}; 