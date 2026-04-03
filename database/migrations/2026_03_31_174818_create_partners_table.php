<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partners', function (Blueprint $table): void {
            $table->id();

            // Agency Info
            $table->string('agency_name');
            $table->string('ssm_number')->unique();

            $table->string('organization_type'); // private, NGO, etc
            $table->integer('years_in_operation');

            $table->text('office_address');
            $table->string('website_url')->nullable();

            // Contact Person
            $table->string('contact_person');
            $table->string('contact_phone')->index();
            $table->string('contact_email');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
    }
};