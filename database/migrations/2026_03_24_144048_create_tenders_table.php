<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenders', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique()->comment('e.g. CNA/2025/WORKS/001');
            $table->string('title');
            $table->text('description');
            $table->enum('category', ['works', 'goods', 'services', 'consultancy']);
            $table->string('procuring_entity')->comment('Ministry or government agency name');
            $table->decimal('budget_estimate', 15, 2)->nullable();
            $table->dateTime('prequalification_deadline');
            $table->dateTime('tender_deadline')->nullable();
            $table->enum('status', ['draft', 'published', 'closed', 'awarded', 'cancelled'])->default('draft');
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->timestamp('published_at')->nullable();
            $table->text('evaluation_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenders');
    }
};
