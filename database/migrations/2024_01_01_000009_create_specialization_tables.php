<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_specializations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->string('specialization');
            $table->string('sub_specialization')->nullable();
            $table->timestamps();
        });

        // Symptom to specialization mapping for auto-assignment
        Schema::create('symptom_specializations', function (Blueprint $table) {
            $table->id();
            $table->string('symptom_keyword');
            $table->string('specialization');
            $table->integer('priority')->default(0);
            $table->timestamps();
        });

        // Add is_paid and assigned columns to appointments
        Schema::table('appointments', function (Blueprint $table) {
            $table->boolean('is_paid')->default(false);
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_specializations');
        Schema::dropIfExists('symptom_specializations');
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['is_paid', 'accepted_at', 'rejected_at', 'rejection_reason']);
        });
    }
};
