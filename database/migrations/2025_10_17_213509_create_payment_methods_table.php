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
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Payment code (e.g., CC, FPX, TNG)
            $table->string('name'); // Display name
            $table->string('category'); // Category: cards, e_wallets, online_banking, etc.
            $table->string('icon')->nullable(); // Icon class name
            $table->text('description')->nullable(); // Description
            $table->boolean('is_enabled')->default(true); // Enable/disable status
            $table->integer('display_order')->default(0); // Order for display
            $table->boolean('is_popular')->default(false); // Mark as popular method
            $table->unsignedBigInteger('usage_count')->default(0); // Track usage count
            $table->decimal('total_amount', 15, 2)->default(0); // Total amount processed
            $table->timestamps();
            
            $table->index(['is_enabled', 'display_order']);
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
