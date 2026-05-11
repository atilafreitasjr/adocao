<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Busca a primeira instituição
        $institution = \App\Models\Institution::first();

        if ($institution) {
            // Admin
            User::create([
                'name' => 'Administrador',
                'email' => 'admin@adocao.com',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'phone' => '(11) 99999-9999',
                'address' => 'Rua do Admin, 100',
                'city' => 'São Paulo',
                'institution_id' => $institution->id,
            ]);

            // Usuário comum
            User::create([
                'name' => 'Usuário Comum',
                'email' => 'usuario@adocao.com',
                'password' => Hash::make('password'),
                'is_admin' => false,
                'phone' => '(11) 98888-8888',
                'address' => 'Rua do Usuário, 200',
                'city' => 'São Paulo',
                'institution_id' => $institution->id,
            ]);
        }
    }
}
