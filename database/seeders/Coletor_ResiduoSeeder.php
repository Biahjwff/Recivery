<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ColetorResiduo;

class Coletor_ResiduoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coletorResiduos = [
            [
                "coletor_id" => 1,
                "residuo_id" => 4,
            ],
            [
                "coletor_id" => 1,
                "residuo_id" => 12,
            ],
            [
                "coletor_id" => 1,
                "residuo_id" => 26,
            ],
            [
                "coletor_id" => 1,
                "residuo_id" => 39,
            ],
        ];

        foreach($coletorResiduos as $coletorResiduo)
            ColetorResiduo::create($coletorResiduo);
    }
}
