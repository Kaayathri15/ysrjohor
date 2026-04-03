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
        Schema::table('campaigns', function (Blueprint $table) {
            // Check if columns don't exist before adding them
            if (!Schema::hasColumn('campaigns', 'name')) {
                $table->string('name')->after('id');
            }
            if (!Schema::hasColumn('campaigns', 'slug')) {
                $table->string('slug')->unique()->after('name');
            }
            if (!Schema::hasColumn('campaigns', 'description')) {
                $table->text('description')->after('slug');
            }
            if (!Schema::hasColumn('campaigns', 'short_description')) {
                $table->string('short_description', 500)->after('description');
            }
            if (!Schema::hasColumn('campaigns', 'goal_amount')) {
                $table->decimal('goal_amount', 12, 2)->after('short_description');
            }
            if (!Schema::hasColumn('campaigns', 'current_amount')) {
                $table->decimal('current_amount', 12, 2)->default(0)->after('goal_amount');
            }
            if (!Schema::hasColumn('campaigns', 'featured_image')) {
                $table->string('featured_image')->nullable()->after('current_amount');
            }
            if (!Schema::hasColumn('campaigns', 'gallery_images')) {
                $table->json('gallery_images')->nullable()->after('featured_image');
            }
            if (!Schema::hasColumn('campaigns', 'start_date')) {
                $table->date('start_date')->after('gallery_images');
            }
            if (!Schema::hasColumn('campaigns', 'end_date')) {
                $table->date('end_date')->after('start_date');
            }
            if (!Schema::hasColumn('campaigns', 'status')) {
                $table->string('status')->default('draft')->after('end_date');
            }
            if (!Schema::hasColumn('campaigns', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('status');
            }
            if (!Schema::hasColumn('campaigns', 'is_urgent')) {
                $table->boolean('is_urgent')->default(false)->after('is_featured');
            }
            if (!Schema::hasColumn('campaigns', 'impact_description')) {
                $table->text('impact_description')->nullable()->after('is_urgent');
            }
            if (!Schema::hasColumn('campaigns', 'target_beneficiaries')) {
                $table->json('target_beneficiaries')->nullable()->after('impact_description');
            }
            if (!Schema::hasColumn('campaigns', 'campaign_type')) {
                $table->string('campaign_type', 100)->after('target_beneficiaries');
            }
            
            // Add indexes for better performance
            $table->index(['status', 'start_date', 'end_date']);
            $table->index(['is_featured', 'status']);
            $table->index(['is_urgent', 'status']);
            $table->index('campaign_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex(['status', 'start_date', 'end_date']);
            $table->dropIndex(['is_featured', 'status']);
            $table->dropIndex(['is_urgent', 'status']);
            $table->dropIndex(['campaign_type']);
            
            // Drop columns (in reverse order)
            $table->dropColumn([
                'campaign_type',
                'target_beneficiaries',
                'impact_description',
                'is_urgent',
                'is_featured',
                'status',
                'end_date',
                'start_date',
                'gallery_images',
                'featured_image',
                'current_amount',
                'goal_amount',
                'short_description',
                'description',
                'slug',
                'name'
            ]);
        });
    }
};
