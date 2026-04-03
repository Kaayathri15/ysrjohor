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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('donor_id')->nullable();
            $table->unsignedBigInteger('campaign_id')->nullable();
            $table->decimal('amount', 12, 2);
            $table->decimal('fee_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->string('type')->default('one_time');
            $table->string('status')->default('pending');
            $table->string('payment_method');
            $table->string('payment_reference')->nullable();
            $table->string('receipt_number')->unique();
            $table->boolean('fee_recovery')->default(false);
            $table->boolean('is_anonymous')->default(false);
            $table->text('donor_message')->nullable();
            $table->text('admin_notes')->nullable();
            $table->json('payment_details')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->text('refund_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
