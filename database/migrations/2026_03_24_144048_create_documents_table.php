<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
            $table->string('section_type')->comment('Which section this document belongs to');
            $table->string('document_type')->comment('e.g. business_registration, tax_clearance');
            $table->string('document_label')->comment('Human-readable label');
            $table->string('file_name');
            $table->string('file_path');
            $table->unsignedBigInteger('file_size')->comment('File size in bytes');
            $table->string('mime_type', 100);
            $table->boolean('is_required')->default(true);
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
