<?php

namespace Database\Seeders;

use App\Models\Professional;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuário de teste
        User::create([
            'name'     => 'Paciente Teste',
            'email'    => 'paciente@teste.com',
            'password' => Hash::make('123456'),
        ]);

        // Profissionais de exemplo
        $professionals = [
            ['name' => 'Dr. Carlos Souza',   'specialty' => 'Cardiologia'],
            ['name' => 'Dra. Ana Lima',       'specialty' => 'Dermatologia'],
            ['name' => 'Dr. Pedro Alves',     'specialty' => 'Ortopedia'],
            ['name' => 'Dra. Mariana Costa',  'specialty' => 'Pediatria'],
            ['name' => 'Dr. Ricardo Santos',  'specialty' => 'Clínico Geral'],
        ];

        foreach ($professionals as $professional) {
            Professional::create($professional);
        }
    }
}
