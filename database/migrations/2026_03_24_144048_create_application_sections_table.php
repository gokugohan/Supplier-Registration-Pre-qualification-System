<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
            $table->enum('section_type', [
                'applicant_info', 'legal_docs', 'financial_capacity',
                'technical_capacity', 'past_experience', 'key_personnel', 'declarations'
            ]);
            $table->json('data')->nullable()->comment('Section-specific form field data');
            $table->boolean('is_complete')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['application_id', 'section_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_sections');
    }
};
