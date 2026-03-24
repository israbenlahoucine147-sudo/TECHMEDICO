<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        User::create([
            'name'      => 'Administrateur',
            'email'     => 'admin@techmedico.com', 
            'password'  => Hash::make('123456789'), 
            'role'      => 'admin',
            'cne' => 'JC9999',
            'telephone' => '0602070025',
        ]);

        $this->call([
            CliniqueSeeder::class,
            MedecinSeeder::class,
        ]);

        
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}