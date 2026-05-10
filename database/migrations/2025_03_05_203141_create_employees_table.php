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
            $table->id();
            $table->string('name')->nullable();
            $table->string('phone1')->nullable();
            $table->string('phone2')->nullable();
            $table->string('phone3')->nullable();
            $table->string('address1')->nullable();
            $table->string('address2')->nullable();
            $table->string('address3')->nullable();
            $table->string('email')->nullable();
           
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->date('birth')->nullable();
            $table->string('age')->nullable();
            $table->string('job_title')->nullable();
            $table->date('job_date')->nullable();
            $table->tinyInteger('gender')->nullable()->comment('0=>female,1=>male');
            $table->tinyInteger('marital_status')->nullable()->comment('1=>married,0=>un married');
            $table->string('no_children')->nullable();
            $table->string('qualification')->nullable();

            $table->unsignedBigInteger('specialization_id')->nullable();
            $table->foreign('specialization_id')->references('id')->on('specializations')->onDelete('set null');

            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');


            $table->timestamps();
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
