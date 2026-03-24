<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MedecinSeeder extends Seeder
{
    public function run(): void
    {
        $medecins = [
            // --- CASABLANCA ---
            ['name' => 'Dr Rachid ELARCHI', 'spec' => 'Pédiatre', 'ville' => 'Casablanca', 'tel' => '0522618282'],
            ['name' => 'Dr Oumaima NAOUR', 'spec' => 'Cardiologue', 'ville' => 'Casablanca', 'tel' => '0522863030'],

            // --- RABAT ---
            ['name' => 'Dr Alae eddine LAGZIRI', 'spec' => 'Cardiologue', 'ville' => 'Rabat', 'tel' => '0537701020'],
            ['name' => 'Dr Rasha MOUMNA', 'spec' => 'Dermatologue', 'ville' => 'Rabat', 'tel' => '0537772030'],

            // --- MARRAKECH ---
            ['name' => 'Dr Mohamed amine RAOUAH', 'spec' => 'Cardiologue', 'ville' => 'Marrakech', 'tel' => '0524441020'],
            ['name' => 'Dr Bahia MENEBHI', 'spec' => 'Cardiologue', 'ville' => 'Marrakech', 'tel' => '0524421040'],

            // --- FÈS ---
            ['name' => 'Dr Fatima Zahra FILALI', 'spec' => 'Cardiologue', 'ville' => 'Fès', 'tel' => '0535621030'],
            ['name' => 'Dr Ghita LAARIF', 'spec' => 'Cardiologue', 'ville' => 'Fès', 'tel' => '0535654050'],

            // --- TANGER ---
            ['name' => 'Dr Farid EL AIDI', 'spec' => 'Cardiologue', 'ville' => 'Tanger', 'tel' => '0539341020'],
            ['name' => 'Dr Manal EL BEJNOUNI', 'spec' => 'Pédiatre', 'ville' => 'Tanger', 'tel' => '0539304560'],

            // --- AGADIR ---
            ['name' => 'Dr Ben cheikh KHADIJA', 'spec' => 'Cardiologue', 'ville' => 'Agadir', 'tel' => '0528848584'],
            ['name' => 'Dr Wassima BELKHO', 'spec' => 'Cardiologue', 'ville' => 'Agadir', 'tel' => '0528842030'],

            // --- NADOR ---
            ['name' => 'Dr Tarik EL HOUARI', 'spec' => 'Cardiologue', 'ville' => 'Nador', 'tel' => '0536601234'],
            ['name' => 'Dr Mohamed AZOUAGH', 'spec' => 'Pédiatre', 'ville' => 'Nador', 'tel' => '0536607080'],

            // --- MEKNÈS ---
            ['name' => 'Dr Mohammed Anas BOUAYAD', 'spec' => 'Ophtalmologue', 'ville' => 'Meknès', 'tel' => '0535537806'],

            // --- OUJDA ---
            ['name' => 'Dr Sanae AGHARBI', 'spec' => 'Cardiologue', 'ville' => 'Oujda', 'tel' => '0536682030'],

            // --- KÉNITRA ---
            ['name' => 'Dr Adil BENYAHYA', 'spec' => 'Cardiologue', 'ville' => 'Kénitra', 'tel' => '0537371020'],

            // --- SALÉ ---
            ['name' => 'Dr Soumia BENAAMMOUCH', 'spec' => 'Cardiologue', 'ville' => 'Salé', 'tel' => '0537812040'],

            // --- TÉMARA ---
            ['name' => 'Dr Hind QAROUACH', 'spec' => 'Cardiologue', 'ville' => 'Témara', 'tel' => '0537604512'],

            // --- MOHAMMEDIA ---
            ['name' => 'Dr Fliti ALAA', 'spec' => 'Cardiologue', 'ville' => 'Mohammedia', 'tel' => '0523314560'],

            // --- TÉTOUAN ---
            ['name' => 'Dr Anas FILALI', 'spec' => 'Généraliste', 'ville' => 'Tétouan', 'tel' => '0539962030'],

            // --- EL JADIDA ---
            ['name' => 'Dr Mostafa EL HACHIMI', 'spec' => 'Cardiologue', 'ville' => 'El Jadida', 'tel' => '0523341020'],

            // --- SAFI ---
            ['name' => 'Dr Ahmed RADID', 'spec' => 'Généraliste', 'ville' => 'Safi', 'tel' => '0524621040'],

            // --- BÉNI MELLAL ---
            ['name' => 'Dr Loubna OUARGA', 'spec' => 'Cardiologue', 'ville' => 'Béni Mellal', 'tel' => '0523482030'],

            // --- LAÂYOUNE ---
            ['name' => 'Dr Ghafour RABEH', 'spec' => 'ORL', 'ville' => 'Laâyoune', 'tel' => '0528892030'],

            // --- DAKHLA ---
            ['name' => 'Dr Brahim EL WALI', 'spec' => 'Généraliste', 'ville' => 'Dakhla', 'tel' => '0528931020'],
        ];

        foreach ($medecins as $m) {
            $email = strtolower(str_replace(['Dr. ', 'Dr ', ' '], ['', '', '.'], $m['name'])) . '@techmedico.ma';
            
            User::create([
                'name'       => $m['name'],
                'email'      => $email,
                'password'   => Hash::make('password123'),
                'role'       => 'medecin',
                'cne'        => strtoupper(substr($m['ville'], 0, 3)) . rand(100, 999),
                'telephone'  => $m['tel'],
                'ville'      => $m['ville'],
                'specialite' => $m['spec'],
            ]);
        }
    }
}