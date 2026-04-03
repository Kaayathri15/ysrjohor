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
            if (!Schema::hasColumn('donations', 'donor_id')) {
                $table->unsignedBigInteger('donor_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('donations', 'campaign_id')) {
                $table->unsignedBigInteger('campaign_id')->nullable()->after('donor_id');
            }
            if (!Schema::hasColumn('donations', 'amount')) {
                $table->decimal('amount', 12, 2)->after('campaign_id');
            }
            if (!Schema::hasColumn('donations', 'fee_amount')) {
                $table->decimal('fee_amount', 12, 2)->default(0)->after('amount');
            }
            if (!Schema::hasColumn('donations', 'total_amount')) {
                $table->decimal('total_amount', 12, 2)->after('fee_amount');
            }
            if (!Schema::hasColumn('donations', 'type')) {
                $table->string('type')->default('one_time')->after('total_amount');
            }
            if (!Schema::hasColumn('donations', 'status')) {
                $table->string('status')->default('pending')->after('type');
            }
            if (!Schema::hasColumn('donations', 'payment_method')) {
                $table->string('payment_method')->after('status');
            }
            if (!Schema::hasColumn('donations', 'payment_reference')) {
                $table->string('payment_reference')->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('donations', 'receipt_number')) {
                $table->string('receipt_number')->unique()->after('payment_reference');
            }
            if (!Schema::hasColumn('donations', 'fee_recovery')) {
                $table->boolean('fee_recovery')->default(false)->after('receipt_number');
            }
            if (!Schema::hasColumn('donations', 'is_anonymous')) {
                $table->boolean('is_anonymous')->default(false)->after('fee_recovery');
            }
            if (!Schema::hasColumn('donations', 'donor_message')) {
                $table->text('donor_message')->nullable()->after('is_anonymous');
            }
            if (!Schema::hasColumn('donations', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('donor_message');
            }
            if (!Schema::hasColumn('donations', 'payment_details')) {
                $table->json('payment_details')->nullable()->after('admin_notes');
            }
            if (!Schema::hasColumn('donations', 'processed_at')) {
                $table->timestamp('processed_at')->nullable()->after('payment_details');
            }
            if (!Schema::hasColumn('donations', 'refunded_at')) {
                $table->timestamp('refunded_at')->nullable()->after('processed_at');
            }
            if (!Schema::hasColumn('donations', 'refund_reason')) {
                $table->text('refund_reason')->nullable()->after('refunded_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            // No-op rollback for safety
        });
    }
};
