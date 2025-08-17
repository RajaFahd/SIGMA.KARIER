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
        Schema::create('students', function (Blueprint $table) {
            $table->bigIncrements('id_student');
            $table->unsignedBigInteger('id_user');
            $table->string('full_name', 100);
            $table->text('desc');
            $table->string('university', 100);
            $table->string('major', 100);
            $table->string('phone', 20);
            $table->text('address');
            $table->text('sosmed')->nullable();
            $table->text('experience');
            $table->text('cv')->nullable();
            $table->text('portfolio')->nullable();
            $table->date('birth_date');
            $table->enum('gender', ['male', 'female']);
            $table->boolean('membership')->default(false);
            $table->string('img', 255)->nullable();
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
