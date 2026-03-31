<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MedecinSeeder extends Seeder
{
    public function run()
    {
        DB::table('medecins')->insert([
            [
                'nom_complet' => 'Dr. Ahmed Ali',
                'specialite' => 'Cardiologue',
                'ville' => 'Casablanca',
                'telephone' => '0614152415',
                'accepte_nouveaux_patients' => true,
            ],
            [
                'nom_complet' => 'Dr. Sara Benjelloun',
                'specialite' => 'Dermatologue',
                'ville' => 'Rabat',
                'telephone' => '0633224151',
                'accepte_nouveaux_patients' => false,
            ],
            [
                'nom_complet' => 'Dr. Youssef El Idrissi',
                'specialite' => 'Radiologue',
                'ville' => 'Marrakech',
                'telephone' => '0600000003',
                'accepte_nouveaux_patients' => true,
            ],
        ]);
    }
}