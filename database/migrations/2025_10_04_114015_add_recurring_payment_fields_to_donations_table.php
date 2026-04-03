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
        Schema::table('donations', function (Blueprint $table) {
            // Add recurring payment fields
            $table->enum('donation_type', ['one_time', 'recurring'])->default('one_time')->after('type');
            $table->string('recurring_frequency')->nullable()->after('donation_type'); // monthly, quarterly, yearly
            $table->date('recurring_start_date')->nullable()->after('recurring_frequency');
            $table->date('recurring_end_date')->nullable()->after('recurring_start_date');
            $table->integer('recurring_installments')->nullable()->after('recurring_end_date'); // null = indefinite
            $table->string('recurring_reference')->nullable()->after('recurring_installments'); // KiplePay recurring payment reference
            $table->enum('recurring_status', ['active', 'paused', 'cancelled', 'completed'])->nullable()->after('recurring_reference');
            $table->timestamp('next_recurring_date')->nullable()->after('recurring_status');
            $table->json('recurring_details')->nullable()->after('next_recurring_date'); // Additional recurring payment details
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            // Drop recurring payment fields
            $table->dropColumn([
                'donation_type',
                'recurring_frequency',
                'recurring_start_date',
                'recurring_end_date',
                'recurring_installments',
                'recurring_reference',
                'recurring_status',
                'next_recurring_date',
                'recurring_details'
            ]);
        });
    }
};
