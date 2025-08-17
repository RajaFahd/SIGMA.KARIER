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
        Schema::create('honors', function (Blueprint $table) {
            $table->bigIncrements('id_honor');
            $table->unsignedBigInteger('id_mentor');
            $table->string('title', 100);
            $table->text('desc');
            $table->date('date_awarded');
            
            $table->foreign('id_mentor')->references('id_mentor')->on('mentors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('honors');
    }
};
