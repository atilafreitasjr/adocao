<?php

namespace Database\Seeders;

use App\Models\Institution;
use Illuminate\Database\Seeder;

class InstitutionSeeder extends Seeder
{
    public function run(): void
    {
        Institution::create([
            'name' => 'Instituição Exemplo 1',
            'email' => 'contato@instituicao1.com',
            'phone' => '(11) 99999-9999',
            'address' => 'Rua das Flores, 123',
            'city' => 'São Paulo',
        ]);

        Institution::create([
            'name' => 'Instituição Exemplo 2',
            'email' => 'contato@instituicao2.com',
            'phone' => '(21) 98888-8888',
            'address' => 'Av. Principal, 456',
            'city' => 'Rio de Janeiro',
        ]);
    }
}
