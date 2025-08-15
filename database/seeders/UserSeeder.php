<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Laila Vitória Marconatto',
                'email' => 'lailamarconatto@gmail.com',
                'password' => bcrypt('admin123'),
                'tipo' => 'Administrador',
            ],
            [
                'name' => 'Yasmin Beber Postai',
                'email' => 'beberyasmin14@gmail.com',
                'password' => bcrypt('admin1234'),
                'tipo' => 'Administrador',
            ],
            [
                'name' => 'Matheus',
                'email' => 'matheusppo@gmail.com',
                'password' => bcrypt('12345678'),
                'tipo' => 'Coletor',
            ],
            [
                'name' => 'Innovare',
                'email' => 'innovare@gmail.com',
                'password' => bcrypt('12345678'),
                'tipo' => 'Ponto de Coleta',
            ],
            [
                'name' => 'IFC',
                'email' => 'ifc@gmail.com',
                'password' => bcrypt('12345678'),
                'tipo' => 'Ponto de Coleta',
            ],
            [
                'name' => 'Boutikão',
                'email' => 'boutikao@gmail.com',
                'password' => bcrypt('12345678'),
                'tipo' => 'Ponto de Coleta',
            ],
            [
                'name' => 'Pessoa default',
                'email' => 'teste@gmail.com',
                'password' => bcrypt('12345678'),
                'tipo' => 'Default',
            ],
        ];

        foreach($users as $user)
            User::create($user);
    }
}
