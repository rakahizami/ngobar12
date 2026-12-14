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
        Schema::create('tb_rayon', function (Blueprint $table) {
            $table->id();
            $table->string('rayon');
            $table->string('ps');
            $table->string('no_ps');
            $table->unsignedInteger('jumlah_murid_rayon')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_rayon');
    }
};
