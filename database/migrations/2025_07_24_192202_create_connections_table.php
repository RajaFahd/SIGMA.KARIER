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
        Schema::create('connections', function (Blueprint $table) {
            $table->bigIncrements('id_connection');
            $table->unsignedBigInteger('id_company')->nullable();
            $table->unsignedBigInteger('id_student')->nullable();
            $table->enum('status', ['pending', 'connected', 'rejected']);
            $table->timestamp('created_at');
            $table->enum('requested_by', ['company', 'student']);

            $table->foreign('id_company')->references('id_company')->on('companies')->onDelete('cascade');
            $table->foreign('id_student')->references('id_student')->on('students')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('connections');
    }
};
