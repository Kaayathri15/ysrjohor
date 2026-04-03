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
            if (!Schema::hasColumn('campaigns', 'summary')) {
                $table->text('summary')->nullable()->after('impact_description');
            }
            if (!Schema::hasColumn('campaigns', 'challenge')) {
                $table->text('challenge')->nullable()->after('summary');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            if (Schema::hasColumn('campaigns', 'challenge')) {
                $table->dropColumn('challenge');
            }
            if (Schema::hasColumn('campaigns', 'summary')) {
                $table->dropColumn('summary');
            }
        });
    }
};


