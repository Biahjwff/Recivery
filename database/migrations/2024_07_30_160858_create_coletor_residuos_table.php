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
        Schema::create('coletor_residuos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coletor_id');
            $table->unsignedBigInteger('residuo_id');

            $table->timestamps();

            $table->foreign('coletor_id')->references('id')->on('coletors')->onDelete('cascade');
            $table->foreign('residuo_id')->references('id')->on('residuos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coletor_residuos');
    }
};
