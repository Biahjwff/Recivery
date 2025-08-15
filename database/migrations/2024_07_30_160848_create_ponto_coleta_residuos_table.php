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
        Schema::create('ponto_coleta_residuos', function (Blueprint $table) { // Correção do nome da tabela
            $table->id();
            $table->unsignedBigInteger('ponto_coleta_id'); // Correção do nome da coluna
            $table->unsignedBigInteger('residuo_id');

            $table->timestamps();
            // Chaves estrangeiras
            $table->foreign('ponto_coleta_id')->references('id')->on('ponto_coletas')->onDelete('cascade');
            $table->foreign('residuo_id')->references('id')->on('residuos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ponto_coleta_residuos'); // Correção do nome da tabela
    }
};
