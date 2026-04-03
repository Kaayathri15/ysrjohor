<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            if (!Schema::hasColumn('campaigns', 'challenge_image')) {
                $table->string('challenge_image')->nullable()->after('challenge');
            }
            if (!Schema::hasColumn('campaigns', 'challenge_bullets')) {
                $table->json('challenge_bullets')->nullable()->after('challenge_image');
            }
            if (!Schema::hasColumn('campaigns', 'challenge_extra_text')) {
                $table->text('challenge_extra_text')->nullable()->after('challenge_bullets');
            }
        });
    }

    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            if (Schema::hasColumn('campaigns', 'challenge_extra_text')) {
                $table->dropColumn('challenge_extra_text');
            }
            if (Schema::hasColumn('campaigns', 'challenge_bullets')) {
                $table->dropColumn('challenge_bullets');
            }
            if (Schema::hasColumn('campaigns', 'challenge_image')) {
                $table->dropColumn('challenge_image');
            }
        });
    }
};


