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
        Schema::create('payments', function (Blueprint $table) {
            $table->bigIncrements('id_payment');
            $table->unsignedBigInteger('id_student');
            $table->decimal('amount', 10, 2);
            $table->enum('methode', ['bank', 'e-wallet', 'qris']);
            $table->datetime('payment_date')->nullable();
            $table->enum('status', ['paid', 'pending', 'failed']);
            
            $table->foreign('id_student')->references('id_student')->on('students')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
