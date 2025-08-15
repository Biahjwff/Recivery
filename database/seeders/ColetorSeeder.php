<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Coletor;

class ColetorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coletores = [
            [
                "nome" => "Recicle e viva",
                "telefone" => "47328372833",
                "detalhes" => "latinhas amassadas",
                "foto" => "coletores/recicle e viva.jpeg",
                "user_id" => 3,
            ],
        ];

        foreach($coletores as $coletor)
            Coletor::create($coletor);
    }
}
