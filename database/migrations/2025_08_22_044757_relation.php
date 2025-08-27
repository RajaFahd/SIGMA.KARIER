<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =========================
        // Mentor - Mentorship (many-to-many)
        // =========================
        Schema::create('mentorship_mentor', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_mentor');
            $table->unsignedBigInteger('id_mentorship');
            $table->timestamps();

            $table->foreign('id_mentor')->references('id_mentor')->on('mentors')->onDelete('cascade');
            $table->foreign('id_mentorship')->references('id_mentorship')->on('mentorships')->onDelete('cascade');
        });

        // =========================
        // Mentor - Class (many-to-many)
        // =========================
        Schema::create('class_mentor', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_mentor');
            $table->unsignedBigInteger('id_class');
            $table->timestamps();

            $table->foreign('id_mentor')->references('id_mentor')->on('mentors')->onDelete('cascade');
            $table->foreign('id_class')->references('id_class')->on('class_models')->onDelete('cascade');
        });

        // =========================
        // Student - Mentorship (many-to-many + payment)
        // =========================
        Schema::create('mentorship_student', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_student');
            $table->unsignedBigInteger('id_mentorship');
            $table->unsignedBigInteger('id_history');
            $table->timestamps();

            $table->foreign('id_student')->references('id_student')->on('students')->onDelete('cascade');
            $table->foreign('id_mentorship')->references('id_mentorship')->on('mentorships')->onDelete('cascade');
            $table->foreign('id_history')->references('id_history')->on('transaction_histories')->onDelete('cascade');
        });

        // =========================
        // Student - Class (many-to-many + payment)
        // =========================
        Schema::create('class_student', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_student');
            $table->unsignedBigInteger('id_class');
            $table->unsignedBigInteger('id_history');
            $table->timestamps();

            $table->foreign('id_student')->references('id_student')->on('students')->onDelete('cascade');
            $table->foreign('id_class')->references('id_class')->on('class_models')->onDelete('cascade');
            $table->foreign('id_history')->references('id_history')->on('transaction_histories')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_student');
        Schema::dropIfExists('mentorship_student');
        Schema::dropIfExists('class_mentor');
        Schema::dropIfExists('mentorship_mentor');
    }
};
