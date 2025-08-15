<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Residuo;

class ResiduoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $residuos = [
        /*1*/   ["descricao" => "Garrafas PET"],
        /*2*/    ["descricao" => "Copos plásticos"],
        /*3*/    ["descricao" => "Sacolas plásticas"],
        /*4*/    ["descricao" => "Tampas de plástico"],
        /*5*/    ["descricao" => "Embalagens e frascos de produtos de plástico"],
        /*6*/    ["descricao" => "Canos e Tubos de PVC"],
        /*7*/    ["descricao" => "Potes plásticos"],
        /*8*/    ["descricao" => "Brinquedos de plástico"],
        /*9*/    ["descricao" => "Embalagens de vidro"],
        /*10*/    ["descricao" => "Copos de vidro"],
        /*11*/    ["descricao" => "Papel de fax"],
        /*12*/    ["descricao" => "Potes de conserva de vidro"],
        /*13*/    ["descricao" => "Cacos de vidro"],
        /*14*/    ["descricao" => "Garrafas de vidro"],
        /*15*/    ["descricao" => "Jornais e Revistas"],
        /*16*/    ["descricao" => "Envelopes"],
        /*17*/    ["descricao" => "Fotocópias"],
        /*18*/    ["descricao" => "Papelão"],
        /*19*/    ["descricao" => "Caixas de pizza"],
        /*20*/    ["descricao" => "Papel Sulfite/Rascunho"],
        /*21*/    ["descricao" => "Cartazes Velhos"],
        /*22*/    ["descricao" => "Folhas de Caderno"],
        /*23*/    ["descricao" => "Cartolinas e papel cartão"],
        /*24*/    ["descricao" => "Embalagens tipo Tetrapak"],
        /*25*/    ["descricao" => "Tampas de metal de Garrafas"],
        /*26*/    ["descricao" => "Latinhas"],
        /*27*/    ["descricao" => "Latas"],
        /*28*/    ["descricao" => "Ferragens"],
        /*29*/    ["descricao" => "Chapas de metal"],
        /*30*/    ["descricao" => "Arames"],
        /*31*/    ["descricao" => "Talheres de metal"],
        /*32*/    ["descricao" => "Panelas sem cabo"],
        /*33*/    ["descricao" => "Papel alumínio limpo"],
        /*34*/    ["descricao" => "Canos de metal"],
        /*35*/    ["descricao" => "Pregos"],
        /*36*/    ["descricao" => "Aerossóis"],
        /*37*/    ["descricao" => "Cobre"],
        /*38*/    ["descricao" => "Embalagem de marmitex"],
        /*39*/    ["descricao" => "Óleo de cozinha"],
        /*40*/    ["descricao" => "Resíduo orgânico"],
        /*41*/    ["descricao" => "Resíduo hospitalar"],
        /*42*/    ["descricao" => "Baterias e pilhas"],
        /*43*/    ["descricao" => "Resíduo químico ou tóxico"],
        ];

        foreach($residuos as $residuo)
            Residuo::create($residuo);
    }
}
