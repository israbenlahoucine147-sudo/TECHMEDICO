<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Clinique;

class CliniqueSeeder extends Seeder
{
    public function run(): void
    {
        $villes = [
            'Casablanca' => [
               
                ['nom' => 'Hôpital Privé Casablanca Ain Sebaâ (Akdital)', 'adresse' => 'Lot. Al Azhar, Ain Sebaâ', 'tel' => '05226-55000'],
                ['nom' => 'Clinique Jerrada Oasis (Akdital)', 'adresse' => '61 Chaouia, Quartier Oasis', 'tel' => '05229-81212'],
                ['nom' => 'Clinique Ain Borja (Akdital)', 'adresse' => '11 Avenue Bin Al Ouidane', 'tel' => '05226-25353'],
                ['nom' => 'Clinique Longchamps (Akdital)', 'adresse' => '15 Rue de la Commission', 'tel' => '05223-63535'],
                ['nom' => 'Hôpital Privé d\'El Jadida (Akdital)', 'adresse' => 'Avenue Mohammed VI', 'tel' => '05233-44444'],
                
                ['nom' => 'Clinique Internationale de Casablanca', 'adresse' => '164 Boulevard Ghandi', 'tel' => '05228-65454'],
                ['nom' => 'Clinique Ghandi', 'adresse' => 'Boulevard Ghandi', 'tel' => '05223-94141'],
                ['nom' => 'Clinique Val d\'Anfa', 'adresse' => 'Avenue Ahmed Charci', 'tel' => '05229-41144'],
                ['nom' => 'Clinique Badr', 'adresse' => '35 Rue Abou Al Alaa Al Maari', 'tel' => '05222-03841'],
                ['nom' => 'Clinique Yasmine', 'adresse' => 'Quartier Oulfa', 'tel' => '05229-13131'],
                ['nom' => 'Clinique Atlas', 'adresse' => 'Boulevard Modibo Keita', 'tel' => '05228-03535'],
                ['nom' => 'Clinique de la Vision', 'adresse' => '139 Boulevard Zerktouni', 'tel' => '05222-72220'],
                ['nom' => 'Clinique Anfa City', 'adresse' => 'Boulevard de la Corniche', 'tel' => '05227-97979'],
                ['nom' => 'Clinique Bellevue', 'adresse' => 'Quartier Maarif', 'tel' => '05222-52525'],
                ['nom' => 'Clinique California', 'adresse' => 'Quartier Californie', 'tel' => '05222-12121'],
                ['nom' => 'Clinique Roseau', 'adresse' => 'Cité El Azhar', 'tel' => '05226-74444'],
                ['nom' => 'Clinique de l\'Oasis', 'adresse' => 'Quartier Oasis', 'tel' => '05223-34455'],
                ['nom' => 'Clinique Blue House', 'adresse' => 'Quartier Anfa', 'tel' => '05223-91111'],
                ['nom' => 'Clinique Maârif', 'adresse' => 'Rue de l\'Oise, Maarif', 'tel' => '05222-34422'],
                ['nom' => 'Clinique Sidi Maârouf', 'adresse' => 'Quartier Sidi Maârouf', 'tel' => '05225-82211'],
                ['nom' => 'Clinique Panoramique', 'adresse' => 'Boulevard Panoramique', 'tel' => '05225-06060'],
                ['nom' => 'Clinique Hermitage', 'adresse' => 'Quartier Hermitage', 'tel' => '05228-21133'],
                ['nom' => 'Clinique Farah', 'adresse' => 'Boulevard 2 Mars', 'tel' => '05228-54411'],
                ['nom' => 'Clinique Saint-Exupéry', 'adresse' => 'Rue Saint-Exupéry', 'tel' => '05222-01010'],
                ['nom' => 'Clinique Belvédère', 'adresse' => 'Quartier Belvédère', 'tel' => '05224-00112'],
                ['nom' => 'Clinique de la Résidence', 'adresse' => 'Boulevard de la Résidence', 'tel' => '05222-78899'],
                ['nom' => 'Clinique El Manar', 'adresse' => 'El Hank', 'tel' => '05223-95566'],
                ['nom' => 'Clinique Pasteur', 'adresse' => 'Boulevard Pasteur', 'tel' => '05222-67788'],
                ['nom' => 'Clinique Da Vinci', 'adresse' => 'Quartier Racine', 'tel' => '05223-61122'],
                ['nom' => 'Clinique Riviera', 'adresse' => 'Quartier Riviera', 'tel' => '05222-54433'],
            ],
            'Rabat' => [
                ['nom' => 'Hôpital Privé de Rabat (Akdital)', 'adresse' => 'Avenue l\'Arganier, Souissi', 'tel' => '05380-00000'],
                ['nom' => 'Clinique Agdal', 'adresse' => '6 Place Ibn Al Qayyim, Agdal', 'tel' => '05376-74545'],
                ['nom' => 'Clinique des Nations Unies', 'adresse' => 'Avenue des Nations Unies', 'tel' => '05377-09090'],
                ['nom' => 'Clinique de l\'Espoir', 'adresse' => 'Avenue Mohammed V', 'tel' => '05377-26565'],
                ['nom' => 'Clinique Al Azhar', 'adresse' => 'Rue El Joulane, Agdal', 'tel' => '05376-72424'],
                ['nom' => 'Clinique Ryad', 'adresse' => 'Avenue Annakhil, Hay Riad', 'tel' => '05377-12222'],
                ['nom' => 'Clinique de la Source', 'adresse' => 'Quartier Souissi', 'tel' => '05377-52222'],
                ['nom' => 'Clinique les Orangers', 'adresse' => 'Quartier Les Orangers', 'tel' => '05372-63333'],
                ['nom' => 'Clinique Méditerranée', 'adresse' => 'Boulevard d\'Algérie', 'tel' => '05377-01122'],
                ['nom' => 'Clinique Chellah', 'adresse' => 'Quartier Hassan', 'tel' => '05377-34411'],
                ['nom' => 'Clinique Atlas Rabat', 'adresse' => 'Quartier de l\'Océan', 'tel' => '05372-00011'],
                ['nom' => 'Clinique du Palais', 'adresse' => 'Quartier Touargas', 'tel' => '05377-66633'],
                ['nom' => 'Clinique de la Vision Rabat', 'adresse' => 'Quartier Hassan', 'tel' => '05372-62626'],
                ['nom' => 'Clinique Spécialisée Al Kawtar', 'adresse' => 'Quartier Mabella', 'tel' => '05376-55544'],
                ['nom' => 'Clinique de Gynécologie Malak', 'adresse' => 'Quartier Agdal', 'tel' => '05377-74433'],
                ['nom' => 'Clinique Al Ghofrane', 'adresse' => 'Quartier Yacoub El Mansour', 'tel' => '05372-88899'],
                ['nom' => 'Clinique Ibn Sina', 'adresse' => 'Avenue Mohammed V', 'tel' => '05377-07070'],
                ['nom' => 'Clinique Souissi', 'adresse' => 'Quartier Souissi', 'tel' => '05376-36363'],
                ['nom' => 'Clinique de la Renaissance', 'adresse' => 'Hay Nahda', 'tel' => '05376-11122'],
                ['nom' => 'Clinique Al Karama', 'adresse' => 'Quartier Hassan', 'tel' => '05377-22244'],
            ],
            'Marrakech' => [
                ['nom' => 'Hôpital Privé de Marrakech (Akdital)', 'adresse' => 'Route de Safi', 'tel' => '05244-44444'],
                ['nom' => 'Clinique Internationale de Marrakech', 'adresse' => 'Route de Guéliz', 'tel' => '05243-69500'],
                ['nom' => 'Clinique Le Marrakech', 'adresse' => 'Avenue Hassan II', 'tel' => '05244-31010'],
                ['nom' => 'Clinique du Sud', 'adresse' => '2 Rue de la Liberté', 'tel' => '05244-47619'],
                ['nom' => 'Clinique de la Ménara', 'adresse' => 'Avenue Prince Moulay Abdellah', 'tel' => '05243-13131'],
                ['nom' => 'Clinique Atlas Marrakech', 'adresse' => 'Boulevard Mohamed VI', 'tel' => '05243-35555'],
                ['nom' => 'Clinique Koutoubia', 'adresse' => 'Avenue de la Ménara', 'tel' => '05244-22233'],
                ['nom' => 'Clinique Chifa', 'adresse' => 'Quartier Guéliz', 'tel' => '05244-33311'],
                ['nom' => 'Clinique de l\'Hivernage', 'adresse' => 'Quartier Hivernage', 'tel' => '05244-33344'],
                ['nom' => 'Clinique de la Palmeraie', 'adresse' => 'Route de la Palmeraie', 'tel' => '05243-00011'],
                ['nom' => 'Clinique Al Badii', 'adresse' => 'Avenue El Joulane', 'tel' => '05244-55566'],
                ['nom' => 'Clinique Dar Essalam', 'adresse' => 'Route d\'Amizmiz', 'tel' => '05243-88811'],
                ['nom' => 'Clinique de l\'Aéroport', 'adresse' => 'M\'hamid', 'tel' => '05243-77744'],
                ['nom' => 'Clinique Ibn Tofail', 'adresse' => 'Quartier Guéliz', 'tel' => '05244-33355'],
                ['nom' => 'Clinique Majorelle', 'adresse' => 'Quartier Majorelle', 'tel' => '05243-32211'],
            ],
            'Agadir' => [
                ['nom' => 'Hôpital Privé d\'Agadir (Akdital)', 'adresse' => 'Quartier Sonaba', 'tel' => '05282-10000'],
                ['nom' => 'Clinique Tilila', 'adresse' => 'Quartier Tilila, Agadir', 'tel' => '05282-34444'],
                ['nom' => 'Clinique Al Massira', 'adresse' => 'Boulevard Hassan II', 'tel' => '05288-42222'],
                ['nom' => 'Clinique Souss', 'adresse' => 'Avenue Kennedy', 'tel' => '05288-45555'],
                ['nom' => 'Clinique Agadir Privé', 'adresse' => 'Quartier Talborjt', 'tel' => '05288-22211'],
                ['nom' => 'Clinique de la Plage', 'adresse' => 'Secteur Touristique', 'tel' => '05288-44433'],
                ['nom' => 'Clinique Al Madina', 'adresse' => 'Avenue des FAR', 'tel' => '05282-33322'],
                ['nom' => 'Clinique Farah Agadir', 'adresse' => 'Quartier Dakhla', 'tel' => '05282-11111'],
                ['nom' => 'Clinique de l\'Atlas', 'adresse' => 'Avenue Hassan II', 'tel' => '05282-22233'],
                ['nom' => 'Clinique Yassine', 'adresse' => 'Quartier Salam', 'tel' => '05282-33344'],
            
            ],
            'Oujda' => [
                ['nom' => 'Clinique Al Farabi', 'adresse' => 'Boulevard Mohammed V', 'tel' => '05366-82525'],
                ['nom' => 'Clinique Al Qods', 'adresse' => 'Boulevard Al Qods', 'tel' => '05366-88888'],
                ['nom' => 'Clinique Oriental', 'adresse' => 'Route de Taza', 'tel' => '05367-00000'],
                ['nom' => 'Clinique du Maghreb', 'adresse' => 'Boulevard Derfoufi', 'tel' => '05366-83333'],
            ],
            'Meknès' => [
                ['nom' => 'Clinique Badr Meknès', 'adresse' => 'Quartier Hamria', 'tel' => '05355-22222'],
                ['nom' => 'Clinique Menara', 'adresse' => 'Boulevard de la Gare', 'tel' => '05355-11111'],
                ['nom' => 'Clinique Sidi Saïd', 'adresse' => 'Avenue My Ismail', 'tel' => '05355-25555'],
            ],
            'Fès' => [
                ['nom' => 'Clinique Al Ghassani', 'adresse' => 'Quartier Al Atlas', 'tel' => '05356-22222'],
                ['nom' => 'Clinique Al Massira Fès', 'adresse' => 'Route d\'Imouzzer', 'tel' => '05356-55555'],
                ['nom' => 'Clinique Atlas Fès', 'adresse' => 'Boulevard Allal Fassi', 'tel' => '05357-33333'],
                ['nom' => 'Clinique Ibn Al Khatib', 'adresse' => 'Route d\'Imouzzer', 'tel' => '05356-11111'],
            ],
            'Kenitra' => [
                ['nom' => 'Clinique Maâmora', 'adresse' => 'Avenue Diouri', 'tel' => '05373-71111'],
                ['nom' => 'Clinique d\'Excellence', 'adresse' => 'Boulevard Mohammed V', 'tel' => '05373-22222'],
                ['nom' => 'Clinique Al Idrissi', 'adresse' => 'Quartier Mimosa', 'tel' => '05373-73333'],
            ],
            'Tétouan' => [
                ['nom' => 'Clinique du Croissant Rouge', 'adresse' => 'Avenue des FAR', 'tel' => '05399-66666'],
                ['nom' => 'Clinique El Nakhla', 'adresse' => 'Route de Sebta', 'tel' => '05399-77777'],
            ],
            'Safi' => [
                ['nom' => 'Clinique Abda', 'adresse' => 'Quartier Administratif', 'tel' => '05246-22222'],
                ['nom' => 'Clinique Rachid', 'adresse' => 'Avenue Kennedy', 'tel' => '05246-11111'],
            ],
            'El Jadida' => [
                ['nom' => 'Clinique El Jadida Privé', 'adresse' => 'Boulevard Mohammed VI', 'tel' => '05233-44444'],
                ['nom' => 'Clinique Atlas El Jadida', 'adresse' => 'Avenue de l\'Alhambra', 'tel' => '05233-55555'],
            ],
            'Mohammedia' => [
                ['nom' => 'Clinique Fedala', 'adresse' => 'Parc de Mohammedia', 'tel' => '05233-22222'],
                ['nom' => 'Clinique Yasmina', 'adresse' => 'Boulevard Hassan II', 'tel' => '05233-11111'],
            ],
            'Béni Mellal' => [
                ['nom' => 'Clinique Day', 'adresse' => 'Avenue Mohammed V', 'tel' => '05234-88888'],
                ['nom' => 'Clinique Ibn Sina', 'adresse' => 'Quartier El Houda', 'tel' => '05234-22222'],
            ],
            'Dakhla' => [
                ['nom' => 'Clinique Dakhla Privé', 'adresse' => 'Avenue Al Walaa', 'tel' => '05289-33333'],
                ['nom' => 'Clinique Oued Eddahab', 'adresse' => 'Quartier Industriel', 'tel' => '05289-44444'],
            ],
            'Tanger' => [
                ['nom' => 'Hôpital Privé de Tanger (Akdital)', 'adresse' => 'Gzenaya', 'tel' => '05393-94444'],
                ['nom' => 'Clinique Internationale de Tanger', 'adresse' => 'Route de Rabat', 'tel' => '05393-00030'],
                ['nom' => 'Clinique Assalam', 'adresse' => 'Avenue Moulay Ismail', 'tel' => '05393-22558'],
                ['nom' => 'Clinique Val Fleuri', 'adresse' => 'Quartier Val Fleuri', 'tel' => '05399-40404'],
                ['nom' => 'Clinique du Détroit', 'adresse' => 'Quartier Malabata', 'tel' => '05393-33333'],
                ['nom' => 'Clinique de la Paix', 'adresse' => 'Route de Tétouan', 'tel' => '05393-11111'],
                ['nom' => 'Clinique Ibn Rochd Tanger', 'adresse' => 'Quartier Iberia', 'tel' => '05393-43434'],
                ['nom' => 'Clinique Tingis', 'adresse' => 'Boulevard Mohammed V', 'tel' => '05393-22222'],
            ],
            'Nador' => [
                ['nom' => 'Clinique Al Matar', 'adresse' => 'Quartier Al Matar, Nador', 'tel' => '05333-36600'],
                ['nom' => 'Clinique El Yakout', 'adresse' => 'Avenue des FAR, Nador', 'tel' => '05336-02020'],
                ['nom' => 'Polyclinique du Rif', 'adresse' => 'Route d\'Oujda, Nador', 'tel' => '05336-06060'],
                ['nom' => 'Clinique de la Paix Nador', 'adresse' => 'Avenue Prince Sidi Mohammed', 'tel' => '05336-10101'],
                ['nom' => 'Clinique Ibn Sina Nador', 'adresse' => 'Quartier Administratif', 'tel' => '05333-50505'],
            ],
            'Oujda' => [
                ['nom' => 'Clinique Al Farabi', 'adresse' => 'Boulevard Mohammed V', 'tel' => '05366-82525'],
                ['nom' => 'Clinique Al Qods', 'adresse' => 'Boulevard Al Qods', 'tel' => '05366-88888'],
                ['nom' => 'Clinique Oriental', 'adresse' => 'Route de Taza', 'tel' => '05367-00000'],
                ['nom' => 'Clinique du Maghreb', 'adresse' => 'Boulevard Derfoufi', 'tel' => '05366-83333'],
                ['nom' => 'Clinique Nakhla', 'adresse' => 'Avenue Allal El Fassi', 'tel' => '05366-10203'],
            ],
            'Fès' => [
                ['nom' => 'Clinique Al Ghassani', 'adresse' => 'Quartier Al Atlas', 'tel' => '05356-22222'],
                ['nom' => 'Clinique Al Massira Fès', 'adresse' => 'Route d\'Imouzzer', 'tel' => '05356-55555'],
                ['nom' => 'Clinique Atlas Fès', 'adresse' => 'Boulevard Allal Fassi', 'tel' => '05357-33333'],
                ['nom' => 'Clinique Ibn Al Khatib', 'adresse' => 'Route d\'Imouzzer', 'tel' => '05356-11111'],
                ['nom' => 'Clinique Dr Benjelloun', 'adresse' => 'Avenue de la Liberté', 'tel' => '05356-24545'],
            ],
            'El Jadida' => [
                ['nom' => 'Hôpital Privé d\'El Jadida (Akdital)', 'adresse' => 'Avenue Mohammed VI', 'tel' => '05233-44444'],
                ['nom' => 'Clinique Atlas El Jadida', 'adresse' => 'Boulevard Al-Qods', 'tel' => '05233-40404'],
                ['nom' => 'Clinique Mazagan', 'adresse' => 'Avenue de France', 'tel' => '05233-52222'],
            ],
            'Safi' => [
                ['nom' => 'Hôpital Privé de Safi (Akdital)', 'adresse' => 'Route de Dar Si Aissa', 'tel' => '05246-45555'],
                ['nom' => 'Clinique Abda', 'adresse' => 'Quartier Administratif', 'tel' => '05246-23333'],
                ['nom' => 'Clinique Rachid', 'adresse' => 'Avenue Kennedy', 'tel' => '05246-10101'],
            ],
        ];

        foreach ($villes as $ville => $cliniques) {
            foreach ($cliniques as $c) {
                Clinique::updateOrCreate(
                    ['nom' => $c['nom']],
                    [
                        'ville' => $ville,
                        'adresse' => $c['adresse'],
                        'telephone' => $c['tel']
                    ]
                );
            }
        }
    }
}