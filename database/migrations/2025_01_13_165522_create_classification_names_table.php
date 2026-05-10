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
        Schema::create('classification_names', function (Blueprint $table) {
            $table->id();
            $table->string('classification1')->default('تصنيف1');
            $table->string('classification2')->default('تصنيف2');
            $table->string('classification3')->default('تصنيف3');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classification_names');
    }
};
