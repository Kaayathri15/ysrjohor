<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            // Check if columns don't exist before adding them
            if (!Schema::hasColumn('payment_methods', 'code')) {
                $table->string('code')->unique()->after('id');
            }
            if (!Schema::hasColumn('payment_methods', 'name')) {
                $table->string('name')->after('code');
            }
            if (!Schema::hasColumn('payment_methods', 'category')) {
                $table->string('category')->after('name');
            }
            if (!Schema::hasColumn('payment_methods', 'icon')) {
                $table->string('icon')->nullable()->after('category');
            }
            if (!Schema::hasColumn('payment_methods', 'description')) {
                $table->text('description')->nullable()->after('icon');
            }
            if (!Schema::hasColumn('payment_methods', 'is_enabled')) {
                $table->boolean('is_enabled')->default(true)->after('description');
            }
            if (!Schema::hasColumn('payment_methods', 'display_order')) {
                $table->integer('display_order')->default(0)->after('is_enabled');
            }
            if (!Schema::hasColumn('payment_methods', 'is_popular')) {
                $table->boolean('is_popular')->default(false)->after('display_order');
            }
            if (!Schema::hasColumn('payment_methods', 'usage_count')) {
                $table->unsignedBigInteger('usage_count')->default(0)->after('is_popular');
            }
            if (!Schema::hasColumn('payment_methods', 'total_amount')) {
                $table->decimal('total_amount', 15, 2)->default(0)->after('usage_count');
            }
        });

        // Add indexes separately to avoid conflicts
        try {
            DB::statement('CREATE INDEX IF NOT EXISTS payment_methods_is_enabled_display_order_index ON payment_methods(is_enabled, display_order)');
        } catch (\Exception $e) {
            // Index might already exist
        }

        try {
            DB::statement('CREATE INDEX IF NOT EXISTS payment_methods_category_index ON payment_methods(category)');
        } catch (\Exception $e) {
            // Index might already exist
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            if (Schema::hasColumn('payment_methods', 'category')) {
                $table->dropIndex('payment_methods_category_index');
            }
            if (Schema::hasColumn('payment_methods', 'is_enabled')) {
                $table->dropIndex('payment_methods_is_enabled_display_order_index');
            }
            
            $columnsToDrop = [
                'code',
                'name',
                'category',
                'icon',
                'description',
                'is_enabled',
                'display_order',
                'is_popular',
                'usage_count',
                'total_amount',
            ];
            
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('payment_methods', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
