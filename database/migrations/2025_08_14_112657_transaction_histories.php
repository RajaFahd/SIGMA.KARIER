<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('transaction_histories', function (Blueprint $table) {
            $table->bigIncrements('id_history');
            $table->unsignedBigInteger('id_student');
            $table->unsignedBigInteger('id_payment')->nullable();
            $table->string('name_item'); // Bisa simpan dalam bentuk string dipisah koma
            $table->decimal('total_payment', 15, 2);
            $table->enum('methode', ['bank', 'e-wallet', 'qris']);
            $table->string('status');
            $table->timestamps();

            $table->foreign('id_student')->references('id_student')->on('students')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_histories');
    }
};
