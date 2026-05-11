<?php

namespace Database\Seeders;

use App\Models\Dog;
use App\Models\DogImage;
use App\Models\Resolution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $institution = \App\Models\Institution::first();

        if (!$institution) {
            $this->call(InstitutionSeeder::class);
            $institution = \App\Models\Institution::first();
        }

        $admin = User::where('email', 'admin@adocao.com')->first();
        if (!$admin) {
            $admin = User::factory()->create([
                'name' => 'Administrador',
                'email' => 'admin@adocao.com',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
                'phone' => '(11) 99999-0000',
                'address' => 'Rua Admin, 123',
                'city' => 'São Paulo',
                'institution_id' => $institution->id,
            ]);
        }

        $user = User::where('email', 'usuario@adocao.com')->first();
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Usuário Teste',
                'email' => 'usuario@adocao.com',
                'password' => Hash::make('user123'),
                'is_admin' => false,
                'phone' => '(11) 98888-0000',
                'address' => 'Rua Usuário, 456',
                'city' => 'São Paulo',
                'institution_id' => $institution->id,
            ]);
        }

        $users = User::factory(3)->create([
            'institution_id' => null,
            'is_admin' => false,
        ]);
        $allUsers = User::all();

        $breeds = ['Vira-lata', 'Labrador', 'Golden Retriever', 'Poodle', 'Bulldog', 'Husky', 'Pastor Alemão', 'Beagle', 'Shih Tzu', 'Pinscher'];
        $catBreeds = ['Siamês', 'Persa', 'Maine Coon', 'Angorá', 'Sphynx', 'Ragdoll', 'Bengal', 'Siberiano', 'British Shorthair', 'Comum'];
        $colors = ['Marrom', 'Preto', 'Branco', 'Caramelo', 'Cinza', 'Dourado', 'Tricolor', 'Malhado'];
        $ages = ['Filhote', '6 meses', '1 ano', '2 anos', '3 anos', '5 anos', '8 anos', 'Idoso'];
        $genders = ['macho', 'femea'];
        $locations = ['Centro', 'Zona Sul', 'Zona Norte', 'Zona Leste', 'Zona Oeste', 'Parque Ibirapiera', 'Praça da República', 'Vila Mariana', 'Pinheiros', 'Moema'];
        $lostDescriptions = [
            'Cachorro muito dócil, está com coleira vermelha. Foi visto pela última vez perto do parque.',
            'Cachorro assustado, pode estar escondido. Atende pelo nome quando chamado.',
            'Fugiu de casa durante uma festa. É muito carinhoso e ama crianças.',
            'Perdido após escapar do quintal. Tem uma mancha branca no peito.',
            'Cachorro idoso, precisa de medicação. Qualquer informação é muito importante.',
        ];
        $adoptionDescriptions = [
            'Cachorro muito dócil e brincalhão. Está vacinado e castrado. Adora crianças.',
            'Resgatado da rua, está em busca de um lar amoroso. É muito carinhoso.',
            'Precisa de um lar tranquilo. É calmo e gosta de ficar no colo.',
            'Filhote cheio de energia! Já está vermifugado e com as vacinas em dia.',
            'Cão adulto, já treinado. Senta, deita e busca bolinha. Companheiro fiel.',
        ];

        foreach ($allUsers as $u) {
            for ($i = 0; $i < 2; $i++) {
                $species = fake()->randomElement(['dog', 'cat']);
                $breed = $species === 'dog' ? fake()->randomElement($breeds) : fake()->randomElement($catBreeds);
                
                $dog = Dog::create([
                    'user_id' => $u->id,
                    'type' => 'lost',
                    'species' => $species,
                    'name' => fake()->firstName(),
                    'breed' => $breed,
                    'color' => fake()->randomElement($colors),
                    'age' => fake()->randomElement($ages),
                    'gender' => fake()->randomElement($genders),
                    'description' => fake()->randomElement($lostDescriptions),
                    'last_seen_location' => fake()->randomElement($locations),
                    'last_seen_date' => fake()->dateTimeBetween('-30 days', '-1 day'),
                    'status' => 'active',
                ]);

                if (fake()->boolean(70)) {
                    DogImage::create([
                        'dog_id' => $dog->id,
                        'path' => 'dogs/' . $dog->id . '/placeholder.jpg',
                    ]);
                }
            }
        }

        for ($i = 0; $i < 6; $i++) {
            $species = fake()->randomElement(['dog', 'cat']);
            $breed = $species === 'dog' ? fake()->randomElement($breeds) : fake()->randomElement($catBreeds);
            
            $dog = Dog::create([
                'user_id' => $admin->id,
                'type' => 'adoption',
                'species' => $species,
                'name' => fake()->firstName(),
                'breed' => $breed,
                'color' => fake()->randomElement($colors),
                'age' => fake()->randomElement($ages),
                'gender' => fake()->randomElement($genders),
                'description' => fake()->randomElement($adoptionDescriptions),
                'status' => 'active',
            ]);

            if (fake()->boolean(80)) {
                DogImage::create([
                    'dog_id' => $dog->id,
                    'path' => 'dogs/' . $dog->id . '/placeholder.jpg',
                ]);
            }

            if (fake()->boolean(30)) {
                Resolution::create([
                    'dog_id' => $dog->id,
                    'outcome' => 'adopted',
                    'description' => 'Encontrou um lar amoroso!',
                ]);
                $dog->update(['status' => 'resolved']);
            }
        }

        foreach ($allUsers as $u) {
            $lostDog = Dog::where('user_id', $u->id)->where('type', 'lost')->first();
            if ($lostDog && fake()->boolean(40)) {
                Resolution::create([
                    'dog_id' => $lostDog->id,
                    'outcome' => fake()->randomElement(['found', 'not_found', 'returned']),
                    'description' => fake()->sentence(),
                ]);
                $lostDog->update(['status' => 'resolved']);
            }
        }
    }
}
