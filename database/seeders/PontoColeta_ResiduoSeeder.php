<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PontoColetaResiduo;

class PontoColeta_ResiduoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pontoResiduos = [
            [
                "ponto_coleta_id" => 1,
                "residuo_id" => 4,
            ],
            [
                "ponto_coleta_id" => 2,
                "residuo_id" => 4,
            ],
            [
                "ponto_coleta_id" => 2,
                "residuo_id" => 12,
            ],
            [
                "ponto_coleta_id" => 2,
                "residuo_id" => 26,
            ],
            [
                "ponto_coleta_id" => 2,
                "residuo_id" => 39,
            ],
            [
                "ponto_coleta_id" => 3,
                "residuo_id" => 4,
            ],
        ];

        foreach($pontoResiduos as $pontoResiduo)
            PontoColetaResiduo::create($pontoResiduo);
    }
}
