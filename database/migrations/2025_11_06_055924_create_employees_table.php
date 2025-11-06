<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id(); // uses auto-increment integer id
            $table->string('employee_id')->unique(); // Employee ID (like 1001)
            $table->string('full_name');
            $table->string('department');
            $table->string('email')->unique();
            $table->string('contact_number')->nullable();
            $table->string('job_title')->nullable();
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
