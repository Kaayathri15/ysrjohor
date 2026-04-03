<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('volunteer_preferences', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('volunteer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->json('areas_of_interest');
            $table->text('other_interests')->nullable();

            $table->json('skills');
            $table->text('other_skills')->nullable();

            $table->string('status')->default('new');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('volunteer_preferences');
    }
};