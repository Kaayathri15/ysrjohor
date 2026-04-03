<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            // Core content
            if (!Schema::hasColumn('campaigns', 'short_description')) {
                $table->string('short_description', 500)->nullable()->after('description');
            }
            if (!Schema::hasColumn('campaigns', 'goal_amount')) {
                $table->decimal('goal_amount', 12, 2)->default(0)->after('short_description');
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
                $table->date('start_date')->nullable()->after('gallery_images');
            }
            if (!Schema::hasColumn('campaigns', 'end_date')) {
                $table->date('end_date')->nullable()->after('start_date');
            }
            if (!Schema::hasColumn('campaigns', 'status')) {
                $table->string('status', 20)->default('draft')->after('end_date');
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
            if (!Schema::hasColumn('campaigns', 'summary')) {
                $table->text('summary')->nullable()->after('impact_description');
            }
            if (!Schema::hasColumn('campaigns', 'challenge')) {
                $table->text('challenge')->nullable()->after('summary');
            }
            if (!Schema::hasColumn('campaigns', 'challenge_image')) {
                $table->string('challenge_image')->nullable()->after('challenge');
            }
            if (!Schema::hasColumn('campaigns', 'challenge_bullets')) {
                $table->json('challenge_bullets')->nullable()->after('challenge_image');
            }
            if (!Schema::hasColumn('campaigns', 'challenge_extra_text')) {
                $table->text('challenge_extra_text')->nullable()->after('challenge_bullets');
            }
            if (!Schema::hasColumn('campaigns', 'target_beneficiaries')) {
                $table->json('target_beneficiaries')->nullable()->after('challenge_extra_text');
            }
            if (!Schema::hasColumn('campaigns', 'campaign_type')) {
                $table->string('campaign_type', 100)->nullable()->after('target_beneficiaries');
            }
        });
    }

    public function down(): void
    {
        // No destructive down to avoid data loss
    }
};


