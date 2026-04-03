<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('volunteers', function (Blueprint $table): void {
            $table->id();

            // Personal & Contact Info
            $table->string('name');
            $table->string('email')->unique();
            $table->string('gender');
            $table->string('phone_no')->index();
            $table->string('availability');

            // Address
            $table->string('address_1');
            $table->string('address_2')->nullable(); // ✅ FIXED
            $table->string('postcode');
            $table->string('district');

            // Health
            $table->boolean('has_physical_disability');
            $table->text('disability_details')->nullable();

            // Employment
            $table->string('employment_status');
            $table->string('other_employment_status')->nullable();
            $table->string('job_title')->nullable(); // ✅ FIXED
            $table->string('company')->nullable();   // ✅ FIXED

            // Emergency Contact
            $table->string('emergency_name');
            $table->string('emergency_phone');
            $table->string('emergency_relationship');

            // Status
            $table->string('status')->default('new');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('volunteers');
    }
};