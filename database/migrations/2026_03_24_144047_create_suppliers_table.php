<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('company_name');
            $table->string('trading_name')->nullable();
            $table->string('nif_number', 20)->unique()->comment('Timor-Leste 9-digit tax ID');
            $table->string('sorca_number', 50)->nullable()->comment('SORCA business registration number');
            $table->enum('business_type', ['local', 'foreign_registered', 'joint_venture'])->default('local');
            $table->string('address_street');
            $table->string('address_suco')->nullable();
            $table->string('address_district')->comment('One of 13 Timor-Leste districts');
            $table->string('address_country')->default('Timor-Leste');
            $table->string('phone', 30);
            $table->string('fax', 30)->nullable();
            $table->string('email');
            $table->string('website')->nullable();
            $table->year('established_year')->nullable();
            $table->integer('number_of_employees')->default(1);
            $table->enum('status', ['pending', 'active', 'suspended', 'blacklisted'])->default('pending');
            $table->timestamp('registered_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
