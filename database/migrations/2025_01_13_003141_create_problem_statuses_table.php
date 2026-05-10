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
        Schema::create('problem_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('problem_id')->nullable();
            $table->foreign('problem_id')->references('id')->on('problems')->onDelete('cascade');
            $table->tinyInteger('status')->default(0);
            $table->text('note')->nullable();
            $table->unsignedBigInteger('close_user_id')->nullable();
            $table->foreign('close_user_id')->references('id')->on('users')->onDelete('set null');
            $table->date('date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('problem_statuses');
    }
};
