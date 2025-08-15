<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PontoColeta;

class PontoColetaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pontoColetas = [
            [
                "nome" => "Innovare ponto de coleta",
                "detalhes" => "detalhes .... Innovare ponto de coleta",
                "latitude" => "-27.2162366",
                "longitude" => "-49.6449580",
                "user_id" => 4,
                "foto" => "pontoColetas/1.jfif",
            ],
            [
                "nome" => "Instituto Federal Catarinense",
                "detalhes" => "detalhes ....Instituto Federal Catarinense",
                "foto" => "pontoColetas/2.png",
                "latitude" => "-27.21208",
                "longitude" => "-49.63978",
                "user_id" => 5,
            ],
            [
                "nome" => "Boutikão ponto de coleta",
                "detalhes" => "detalhes .... Boutikão ponto de coleta",
                "foto" => "pontoColetas/3.jfif",
                "latitude" => "-27.2135110",
                "longitude" => "-49.6366920",
                "user_id" => 6,
            ],
        ];

        foreach($pontoColetas as $pontoColeta)
            PontoColeta::create($pontoColeta);
    }
}
