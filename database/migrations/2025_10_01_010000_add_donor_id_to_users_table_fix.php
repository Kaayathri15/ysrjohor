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
        if (!Schema::hasColumn('users', 'donor_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('donor_id')->nullable()->unique()->after('role_id')->constrained('donors')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'donor_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropConstrainedForeignId('donor_id');
            });
        }
    }
};


