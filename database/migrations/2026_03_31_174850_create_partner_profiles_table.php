<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partner_profiles', function (Blueprint $table): void {
            $table->id();

            // Relationship
            $table->foreignId('partner_id')
                ->constrained()
                ->cascadeOnDelete();

            // Capacity & Offerings
            $table->json('core_services'); // multi-select
            $table->text('target_experience');

            $table->string('staff_count');
            $table->string('partnership_category');

            $table->text('proposed_contribution');
            $table->json('geographic_coverage'); // multi-select

            // Compliance
            $table->text('csr_track_record');
            $table->text('conflict_of_interest');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_profiles');
    }
};