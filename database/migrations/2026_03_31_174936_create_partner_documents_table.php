<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partner_documents', function (Blueprint $table): void {
            $table->id();

            // Relationship
            $table->foreignId('partner_id')
                ->constrained()
                ->cascadeOnDelete();

            // File Paths
            $table->string('profile_document_path');
            $table->string('ssm_document_path');
            $table->string('audit_document_path')->nullable();

            // Legal Agreements
            $table->boolean('authorized_signatory');
            $table->boolean('pdpa_consent');

            // Status
            $table->string('status')->default('new'); // new, active, inactive

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_documents');
    }
};