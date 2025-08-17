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
        Schema::create('job_listings', function (Blueprint $table) {
            $table->bigIncrements('id_job');
            $table->unsignedBigInteger('id_company');
            $table->unsignedBigInteger('id_admin')->nullable();
            $table->string('title', 100);
            $table->text('desc');
            $table->text('requirement');
            $table->string('location', 100);
            $table->enum('type_work', ['remote', 'onsite', 'hybrid']);
            $table->enum('type_paid', ['paid', 'unpaid']);
            $table->integer('quota')->nullable();
            $table->enum('status', ['verified', 'pending']);
            $table->datetime('deadline');
            $table->timestamp('created_at');
            
            $table->foreign('id_company')->references('id_company')->on('companies')->onDelete('cascade');
            $table->foreign('id_admin')->references('id_admin')->on('admins')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
