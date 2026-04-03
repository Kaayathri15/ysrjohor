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
        Schema::table('donors', function (Blueprint $table) {
            $table->string('first_name')->after('id');
            $table->string('last_name')->after('first_name');
            $table->string('email')->unique()->after('last_name');
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('address', 500)->nullable()->after('phone');
            $table->string('city', 100)->nullable()->after('address');
            $table->string('state', 100)->nullable()->after('city');
            $table->string('country', 100)->nullable()->after('state');
            $table->string('postal_code', 20)->nullable()->after('country');
            $table->date('date_of_birth')->nullable()->after('postal_code');
            $table->string('gender', 32)->nullable()->after('date_of_birth');
            $table->string('occupation', 100)->nullable()->after('gender');
            $table->string('company', 100)->nullable()->after('occupation');
            $table->text('notes')->nullable()->after('company');
            $table->boolean('is_anonymous')->default(false)->after('notes');
            $table->boolean('email_opt_in')->default(false)->after('is_anonymous');
            $table->boolean('sms_opt_in')->default(false)->after('email_opt_in');
            $table->json('communication_preferences')->nullable()->after('sms_opt_in');
            $table->decimal('total_donated', 12, 2)->default(0)->after('communication_preferences');
            $table->unsignedInteger('donation_count')->default(0)->after('total_donated');
            $table->timestamp('last_donation_at')->nullable()->after('donation_count');
            $table->timestamp('email_verified_at')->nullable()->after('last_donation_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donors', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'email',
                'phone',
                'address',
                'city',
                'state',
                'country',
                'postal_code',
                'date_of_birth',
                'gender',
                'occupation',
                'company',
                'notes',
                'is_anonymous',
                'email_opt_in',
                'sms_opt_in',
                'communication_preferences',
                'total_donated',
                'donation_count',
                'last_donation_at',
                'email_verified_at',
            ]);
        });
    }
};
