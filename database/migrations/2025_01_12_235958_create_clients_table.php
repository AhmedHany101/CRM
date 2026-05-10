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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('subscription_type')->nullable();
            $table->string('address')->nullable();
            $table->string('governorate')->nullable();
            $table->string('phone2')->nullable();
            $table->string('landline_number')->nullable();
            $table->string('email')->nullable();
            $table->string('book_number')->nullable();
            $table->string('delegate')->nullable();
            $table->string('classification1')->nullable();
            $table->string('classification2')->nullable();
            $table->string('classification3')->nullable();
            $table->string('status')->nullable();
            $table->string('client_color')->nullable();
            $table->string('report_color')->nullable();
            $table->string('fingerprint')->nullable();
            $table->softDeletes();
            $table->string('code');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
