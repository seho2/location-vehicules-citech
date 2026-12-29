<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\User;
use App\Models\Vehicule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Remplit la base au départ : un administrateur, 3 catégories et 10 voitures.
     * Un client de démonstration est ajouté pour pouvoir tester l'application mobile.
     */
    public function run(): void
    {
        // Compte administrateur du site web
        User::updateOrCreate(
            ['email' => 'admin@location.test'],
            [
                'nom' => 'Admin',
                'prenom' => 'Super',
                'telephone' => '+229 90000000',
                'numero_permis' => null,
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        // Compte client de démonstration (utile pour tester l'application mobile)
        User::updateOrCreate(
            ['email' => 'client@location.test'],
            [
                'nom' => 'Dossou',
                'prenom' => 'Kossi',
                'telephone' => '+229 91000000',
                'numero_permis' => 'BJ-2026-0001',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CLIENT,
            ]
        );

        // 3 catégories
        $categories = collect([
            ['libelle' => 'Citadine', 'description' => 'Petites voitures économiques, idéales en ville.'],
            ['libelle' => 'Berline', 'description' => 'Voitures confortables pour les longs trajets.'],
            ['libelle' => '4x4', 'description' => 'Véhicules robustes pour les pistes et la route.'],
        ])->mapWithKeys(fn (array $categorie) => [
            $categorie['libelle'] => Categorie::updateOrCreate(
                ['libelle' => $categorie['libelle']],
                ['description' => $categorie['description']]
            ),
        ]);

        // 10 voitures
        $vehicules = [
            ['categorie' => 'Citadine', 'marque' => 'Toyota', 'modele' => 'Yaris', 'immatriculation' => 'AB-123-CD', 'annee' => 2022, 'carburant' => 'essence', 'boite' => 'manuelle', 'nb_places' => 5, 'prix_jour' => 25000, 'statut' => 'disponible'],
            ['categorie' => 'Citadine', 'marque' => 'Hyundai', 'modele' => 'i10', 'immatriculation' => 'AB-124-CD', 'annee' => 2021, 'carburant' => 'essence', 'boite' => 'manuelle', 'nb_places' => 5, 'prix_jour' => 20000, 'statut' => 'disponible'],
            ['categorie' => 'Citadine', 'marque' => 'Kia', 'modele' => 'Picanto', 'immatriculation' => 'AB-125-CD', 'annee' => 2023, 'carburant' => 'essence', 'boite' => 'automatique', 'nb_places' => 4, 'prix_jour' => 22000, 'statut' => 'disponible'],
            ['categorie' => 'Berline', 'marque' => 'Toyota', 'modele' => 'Corolla', 'immatriculation' => 'AB-126-CD', 'annee' => 2023, 'carburant' => 'hybride', 'boite' => 'automatique', 'nb_places' => 5, 'prix_jour' => 35000, 'statut' => 'disponible'],
            ['categorie' => 'Berline', 'marque' => 'Peugeot', 'modele' => '508', 'immatriculation' => 'AB-127-CD', 'annee' => 2022, 'carburant' => 'diesel', 'boite' => 'automatique', 'nb_places' => 5, 'prix_jour' => 40000, 'statut' => 'disponible'],
            ['categorie' => 'Berline', 'marque' => 'Renault', 'modele' => 'Mégane', 'immatriculation' => 'AB-128-CD', 'annee' => 2021, 'carburant' => 'diesel', 'boite' => 'manuelle', 'nb_places' => 5, 'prix_jour' => 30000, 'statut' => 'disponible'],
            ['categorie' => '4x4', 'marque' => 'Toyota', 'modele' => 'Land Cruiser', 'immatriculation' => 'AB-129-CD', 'annee' => 2022, 'carburant' => 'diesel', 'boite' => 'automatique', 'nb_places' => 7, 'prix_jour' => 75000, 'statut' => 'disponible'],
            ['categorie' => '4x4', 'marque' => 'Nissan', 'modele' => 'X-Trail', 'immatriculation' => 'AB-130-CD', 'annee' => 2021, 'carburant' => 'essence', 'boite' => 'automatique', 'nb_places' => 5, 'prix_jour' => 55000, 'statut' => 'disponible'],
            ['categorie' => '4x4', 'marque' => 'Mitsubishi', 'modele' => 'Pajero', 'immatriculation' => 'AB-131-CD', 'annee' => 2020, 'carburant' => 'diesel', 'boite' => 'manuelle', 'nb_places' => 7, 'prix_jour' => 60000, 'statut' => 'loue'],
            ['categorie' => '4x4', 'marque' => 'Ford', 'modele' => 'Ranger', 'immatriculation' => 'AB-132-CD', 'annee' => 2023, 'carburant' => 'diesel', 'boite' => 'manuelle', 'nb_places' => 5, 'prix_jour' => 65000, 'statut' => 'maintenance'],
        ];

        foreach ($vehicules as $vehicule) {
            Vehicule::updateOrCreate(
                ['immatriculation' => $vehicule['immatriculation']],
                [
                    'categorie_id' => $categories[$vehicule['categorie']]->id,
                    'marque' => $vehicule['marque'],
                    'modele' => $vehicule['modele'],
                    'annee' => $vehicule['annee'],
                    'carburant' => $vehicule['carburant'],
                    'boite' => $vehicule['boite'],
                    'nb_places' => $vehicule['nb_places'],
                    'prix_jour' => $vehicule['prix_jour'],
                    'statut' => $vehicule['statut'],
                ]
            );
        }
    }
}
