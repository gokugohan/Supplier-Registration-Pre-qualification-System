<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained()->onDelete('cascade');
            $table->foreignId('tender_id')->constrained()->onDelete('cascade');
            $table->string('application_number')->unique()->comment('Auto-generated: APP-2025-0001');
            $table->enum('status', [
                'draft', 'submitted', 'under_review',
                'compliant', 'non_compliant', 'approved', 'rejected'
            ])->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->boolean('legal_compliance_passed')->nullable();
            $table->decimal('total_score', 5, 2)->nullable();
            $table->enum('final_decision', ['qualified', 'not_qualified'])->nullable();
            $table->text('decision_notes')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->foreignId('decided_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->unique(['supplier_id', 'tender_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
