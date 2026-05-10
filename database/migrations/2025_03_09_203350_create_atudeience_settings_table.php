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
        Schema::create('atudeience_settings', function (Blueprint $table) {
            $table->id();
            $table->float('shift_hours',10,2)->default(0);
            $table->tinyInteger('atudiences_type')->default(0)->comment('0->barcod,1=>qr_code,2=>two');
            $table->float('last_action')->default(16);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atudeience_settings');
    }
};
