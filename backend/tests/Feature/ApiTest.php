<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Location;
use App\Models\User;
use App\Models\Vehicule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function creerCategorie(string $libelle = 'Berline'): Categorie
    {
        return Categorie::firstOrCreate(['libelle' => $libelle], ['description' => 'Test']);
    }

    private function creerVehicule(array $attributs = []): Vehicule
    {
        $categorie = $attributs['categorie'] ?? $this->creerCategorie();

        return Vehicule::create(array_merge([
            'categorie_id' => $categorie->id,
            'marque' => 'Toyota',
            'modele' => 'Corolla',
            'immatriculation' => 'AB-'.fake()->unique()->numerify('###-CD'),
            'annee' => 2023,
            'carburant' => 'essence',
            'boite' => 'manuelle',
            'nb_places' => 5,
            'prix_jour' => 25000,
            'photo' => null,
            'statut' => 'disponible',
        ], array_diff_key($attributs, ['categorie' => true])));
    }

    private function creerClient(array $attributs = []): User
    {
        return User::factory()->create($attributs);
    }

    // ---------------------------------------------------------------
    // Inscription / connexion / déconnexion / profil
    // ---------------------------------------------------------------

    public function test_register_cree_un_client_et_renvoie_un_jeton(): void
    {
        $reponse = $this->postJson('/api/register', [
            'nom' => 'Dossou',
            'prenom' => 'Kossi',
            'telephone' => '+229 91000000',
            'email' => 'kossi@example.com',
            'numero_permis' => 'BJ-2026-0001',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $reponse->assertCreated()
            ->assertJsonStructure(['token', 'user' => ['id', 'nom', 'prenom', 'email', 'telephone', 'numero_permis', 'role']])
            ->assertJsonPath('user.role', 'client')
            ->assertJsonPath('user.email', 'kossi@example.com');

        $this->assertNotEmpty($reponse->json('token'));
        $this->assertDatabaseHas('users', ['email' => 'kossi@example.com', 'role' => 'client']);
    }

    public function test_register_refuse_un_email_deja_utilise_et_un_role_admin(): void
    {
        $this->creerClient(['email' => 'existe@example.com']);

        $this->postJson('/api/register', [
            'nom' => 'A', 'prenom' => 'B', 'telephone' => '1',
            'email' => 'existe@example.com', 'numero_permis' => 'X',
            'password' => 'secret123', 'password_confirmation' => 'secret123',
        ])->assertStatus(422)->assertJsonValidationErrors('email');

        $this->postJson('/api/register', [
            'nom' => 'A', 'prenom' => 'B', 'telephone' => '1',
            'email' => 'nouveau@example.com', 'numero_permis' => 'X',
            'password' => 'secret123', 'password_confirmation' => 'secret123',
            'role' => 'admin',
        ])->assertCreated()->assertJsonPath('user.role', 'client');

        $this->assertDatabaseHas('users', ['email' => 'nouveau@example.com', 'role' => 'client']);
    }

    public function test_login_renvoie_le_jeton_et_les_infos_du_client(): void
    {
        $client = $this->creerClient(['email' => 'login@example.com']);

        $this->postJson('/api/login', ['email' => 'login@example.com', 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'nom', 'prenom', 'email', 'role']])
            ->assertJsonPath('user.id', $client->id);
    }

    public function test_login_refuse_un_mauvais_mot_de_passe(): void
    {
        $this->creerClient(['email' => 'login@example.com']);

        $this->postJson('/api/login', ['email' => 'login@example.com', 'password' => 'mauvais'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }

    public function test_un_admin_ne_peut_pas_se_connecter_a_l_api(): void
    {
        User::factory()->admin()->create(['email' => 'admin@example.com']);

        $this->postJson('/api/login', ['email' => 'admin@example.com', 'password' => 'password'])
            ->assertStatus(422);
    }

    public function test_logout_supprime_le_jeton(): void
    {
        $client = $this->creerClient();
        $jeton = $client->createToken('mobile')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$jeton)
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_user_renvoie_et_modifie_le_profil(): void
    {
        $client = $this->creerClient(['nom' => 'Ancien']);
        Sanctum::actingAs($client);

        $this->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('nom', 'Ancien');

        $this->putJson('/api/user', [
            'nom' => 'Nouveau',
            'prenom' => 'Kossi',
            'telephone' => '+229 99999999',
            'email' => $client->email,
            'numero_permis' => 'BJ-2026-9999',
        ])->assertOk()->assertJsonPath('nom', 'Nouveau');

        $this->assertDatabaseHas('users', ['id' => $client->id, 'nom' => 'Nouveau', 'numero_permis' => 'BJ-2026-9999']);
    }

    // ---------------------------------------------------------------
    // Routes libres : catégories et véhicules
    // ---------------------------------------------------------------

    public function test_categories_est_accessible_sans_connexion(): void
    {
        $this->creerCategorie('Citadine');

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.libelle', 'Citadine');
    }

    public function test_vehicules_ne_liste_que_les_voitures_disponibles(): void
    {
        $this->creerVehicule(['modele' => 'Dispo', 'statut' => 'disponible']);
        $this->creerVehicule(['modele' => 'Loue', 'statut' => 'loue']);
        $this->creerVehicule(['modele' => 'Maint', 'statut' => 'maintenance']);

        $this->getJson('/api/vehicules')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.modele', 'Dispo');
    }

    public function test_vehicules_se_filtre_par_categorie_et_recherche(): void
    {
        $citadine = $this->creerCategorie('Citadine');
        $berline = $this->creerCategorie('Berline');
        $this->creerVehicule(['categorie' => $citadine, 'marque' => 'Toyota', 'modele' => 'Yaris']);
        $this->creerVehicule(['categorie' => $berline, 'marque' => 'Peugeot', 'modele' => '508']);
        $this->creerVehicule(['categorie' => $berline, 'marque' => 'Toyota', 'modele' => 'Corolla']);

        $this->getJson('/api/vehicules?categorie_id='.$citadine->id)
            ->assertOk()->assertJsonCount(1)->assertJsonPath('0.modele', 'Yaris');

        $this->getJson('/api/vehicules?search=toyota')
            ->assertOk()->assertJsonCount(2);

        $this->getJson('/api/vehicules?search=corolla')
            ->assertOk()->assertJsonCount(1)->assertJsonPath('0.modele', 'Corolla');
    }

    public function test_detail_vehicule_renvoie_la_photo_complete(): void
    {
        $vehicule = $this->creerVehicule(['photo' => 'vehicules/corolla.jpg']);

        $reponse = $this->getJson('/api/vehicules/'.$vehicule->id)
            ->assertOk()
            ->assertJsonPath('id', $vehicule->id)
            ->assertJsonPath('photo_url', url('/storage/vehicules/corolla.jpg'));

        $this->assertNotNull($reponse->json('photo_url'));
    }

    public function test_detail_vehicule_404_si_inexistant(): void
    {
        $this->getJson('/api/vehicules/999')->assertNotFound();
    }

    // ---------------------------------------------------------------
    // Demandes de location
    // ---------------------------------------------------------------

    public function test_un_client_cree_une_demande_et_laravel_calcule_les_montants(): void
    {
        $client = $this->creerClient();
        $vehicule = $this->creerVehicule(['prix_jour' => 25000]);
        Sanctum::actingAs($client);

        $reponse = $this->postJson('/api/locations', [
            'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-01-10',
            'date_fin' => '2027-01-14',
            'lieu_prise_en_charge' => 'Agence de Cotonou',
            'commentaire' => 'Je passe vers 9 h',
        ]);

        $reponse->assertCreated()
            ->assertJsonPath('statut', 'en_attente')
            ->assertJsonPath('nb_jours', 5)
            ->assertJsonPath('montant_total', '125000.00');

        $this->assertDatabaseHas('locations', [
            'user_id' => $client->id,
            'vehicule_id' => $vehicule->id,
            'nb_jours' => 5,
            'statut' => 'en_attente',
        ]);
    }

    public function test_le_prix_envoye_par_le_telephone_est_ignore(): void
    {
        $client = $this->creerClient();
        $vehicule = $this->creerVehicule(['prix_jour' => 25000]);
        Sanctum::actingAs($client);

        $this->postJson('/api/locations', [
            'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-01-10',
            'date_fin' => '2027-01-14',
            'lieu_prise_en_charge' => 'Cotonou',
            'montant_total' => 1,
            'nb_jours' => 1,
            'statut' => 'validee',
        ])->assertCreated()
            ->assertJsonPath('nb_jours', 5)
            ->assertJsonPath('montant_total', '125000.00')
            ->assertJsonPath('statut', 'en_attente');
    }

    public function test_une_location_exige_une_connexion(): void
    {
        $this->postJson('/api/locations', [])->assertUnauthorized();
        $this->getJson('/api/locations')->assertUnauthorized();
    }

    public function test_un_admin_ne_peut_pas_utiliser_les_routes_client_de_location(): void
    {
        $admin = User::factory()->admin()->create();
        Sanctum::actingAs($admin);

        $this->getJson('/api/locations')->assertForbidden();
    }

    public function test_la_date_de_debut_ne_peut_pas_etre_dans_le_passe(): void
    {
        Sanctum::actingAs($this->creerClient());
        $vehicule = $this->creerVehicule();

        $this->postJson('/api/locations', [
            'vehicule_id' => $vehicule->id,
            'date_debut' => now()->subDay()->toDateString(),
            'date_fin' => now()->addDays(2)->toDateString(),
            'lieu_prise_en_charge' => 'Cotonou',
        ])->assertStatus(422)->assertJsonValidationErrors('date_debut');
    }

    public function test_la_date_de_fin_ne_peut_pas_etre_avant_la_date_de_debut(): void
    {
        Sanctum::actingAs($this->creerClient());
        $vehicule = $this->creerVehicule();

        $this->postJson('/api/locations', [
            'vehicule_id' => $vehicule->id,
            'date_debut' => now()->addDays(5)->toDateString(),
            'date_fin' => now()->addDays(3)->toDateString(),
            'lieu_prise_en_charge' => 'Cotonou',
        ])->assertStatus(422)->assertJsonValidationErrors('date_fin');
    }

    public function test_une_location_dun_seul_jour_compte_un_jour(): void
    {
        Sanctum::actingAs($this->creerClient());
        $vehicule = $this->creerVehicule(['prix_jour' => 20000]);

        $this->postJson('/api/locations', [
            'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-02-01',
            'date_fin' => '2027-02-01',
            'lieu_prise_en_charge' => 'Cotonou',
        ])->assertCreated()
            ->assertJsonPath('nb_jours', 1)
            ->assertJsonPath('montant_total', '20000.00');
    }

    public function test_on_ne_peut_pas_louer_une_voiture_non_disponible(): void
    {
        Sanctum::actingAs($this->creerClient());
        $vehicule = $this->creerVehicule(['statut' => 'loue']);

        $this->postJson('/api/locations', [
            'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-03-01',
            'date_fin' => '2027-03-03',
            'lieu_prise_en_charge' => 'Cotonou',
        ])->assertStatus(422);
    }

    public function test_on_ne_peut_pas_louer_une_voiture_deja_reservee_sur_les_memes_dates(): void
    {
        $vehicule = $this->creerVehicule();
        $autre = $this->creerClient();

        // Réservation validée du 10 au 14 janvier
        Location::create([
            'user_id' => $autre->id,
            'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-01-10',
            'date_fin' => '2027-01-14',
            'lieu_prise_en_charge' => 'Cotonou',
            'nb_jours' => 5,
            'montant_total' => 125000,
            'statut' => 'validee',
        ]);

        Sanctum::actingAs($this->creerClient());

        // Chevauchement en plein milieu
        $this->postJson('/api/locations', [
            'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-01-12',
            'date_fin' => '2027-01-16',
            'lieu_prise_en_charge' => 'Cotonou',
        ])->assertStatus(422);

        // Chevauchement au premier jour
        $this->postJson('/api/locations', [
            'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-01-14',
            'date_fin' => '2027-01-15',
            'lieu_prise_en_charge' => 'Cotonou',
        ])->assertStatus(422);

        // Juste avant : autorisé
        $this->postJson('/api/locations', [
            'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-01-08',
            'date_fin' => '2027-01-09',
            'lieu_prise_en_charge' => 'Cotonou',
        ])->assertCreated();

        // Juste après : autorisé
        $this->postJson('/api/locations', [
            'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-01-15',
            'date_fin' => '2027-01-17',
            'lieu_prise_en_charge' => 'Cotonou',
        ])->assertCreated();
    }

    public function test_une_location_en_cours_bloque_aussi_les_memes_dates_mais_pas_une_demande_en_attente_ou_annulee(): void
    {
        $vehicule = $this->creerVehicule();
        $autre = $this->creerClient();

        foreach (['en_attente', 'annulee', 'refusee'] as $statut) {
            Location::create([
                'user_id' => $autre->id,
                'vehicule_id' => $vehicule->id,
                'date_debut' => '2027-04-10',
                'date_fin' => '2027-04-12',
                'lieu_prise_en_charge' => 'Cotonou',
                'nb_jours' => 3,
                'montant_total' => 75000,
                'statut' => $statut,
            ]);
        }

        Sanctum::actingAs($this->creerClient());

        $this->postJson('/api/locations', [
            'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-04-10',
            'date_fin' => '2027-04-12',
            'lieu_prise_en_charge' => 'Cotonou',
        ])->assertCreated();

        Location::create([
            'user_id' => $autre->id,
            'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-05-10',
            'date_fin' => '2027-05-12',
            'lieu_prise_en_charge' => 'Cotonou',
            'nb_jours' => 3,
            'montant_total' => 75000,
            'statut' => 'en_cours',
        ]);

        $this->postJson('/api/locations', [
            'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-05-11',
            'date_fin' => '2027-05-13',
            'lieu_prise_en_charge' => 'Cotonou',
        ])->assertStatus(422);
    }

    public function test_un_client_ne_voit_que_ses_propres_demandes(): void
    {
        $vehicule = $this->creerVehicule();
        $client = $this->creerClient();
        $autre = $this->creerClient();

        $sienne = Location::create([
            'user_id' => $client->id, 'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-06-01', 'date_fin' => '2027-06-02',
            'lieu_prise_en_charge' => 'Cotonou', 'nb_jours' => 2, 'montant_total' => 50000, 'statut' => 'en_attente',
        ]);
        $celleDeLAutre = Location::create([
            'user_id' => $autre->id, 'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-06-05', 'date_fin' => '2027-06-06',
            'lieu_prise_en_charge' => 'Cotonou', 'nb_jours' => 2, 'montant_total' => 50000, 'statut' => 'en_attente',
        ]);

        Sanctum::actingAs($client);

        $this->getJson('/api/locations')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.id', $sienne->id);

        $this->getJson('/api/locations/'.$sienne->id)->assertOk()->assertJsonPath('id', $sienne->id);
        $this->getJson('/api/locations/'.$celleDeLAutre->id)->assertNotFound();
        $this->patchJson('/api/locations/'.$celleDeLAutre->id.'/annuler')->assertNotFound();
    }

    public function test_le_client_peut_annuler_une_demande_en_attente(): void
    {
        $client = $this->creerClient();
        $vehicule = $this->creerVehicule();
        $location = Location::create([
            'user_id' => $client->id, 'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-06-01', 'date_fin' => '2027-06-02',
            'lieu_prise_en_charge' => 'Cotonou', 'nb_jours' => 2, 'montant_total' => 50000, 'statut' => 'en_attente',
        ]);

        Sanctum::actingAs($client);

        $this->patchJson('/api/locations/'.$location->id.'/annuler')
            ->assertOk()
            ->assertJsonPath('statut', 'annulee');
    }

    public function test_le_client_ne_peut_annuler_que_si_la_demande_est_en_attente(): void
    {
        $client = $this->creerClient();
        $vehicule = $this->creerVehicule();

        foreach (['validee', 'refusee', 'en_cours', 'terminee', 'annulee'] as $statut) {
            $location = Location::create([
                'user_id' => $client->id, 'vehicule_id' => $vehicule->id,
                'date_debut' => '2027-06-01', 'date_fin' => '2027-06-02',
                'lieu_prise_en_charge' => 'Cotonou', 'nb_jours' => 2, 'montant_total' => 50000, 'statut' => $statut,
            ]);

            Sanctum::actingAs($client);

            $this->patchJson('/api/locations/'.$location->id.'/annuler')
                ->assertStatus(422);
        }
    }

    public function test_le_client_voit_le_motif_de_refus(): void
    {
        $client = $this->creerClient();
        $vehicule = $this->creerVehicule();
        $location = Location::create([
            'user_id' => $client->id, 'vehicule_id' => $vehicule->id,
            'date_debut' => '2027-06-01', 'date_fin' => '2027-06-02',
            'lieu_prise_en_charge' => 'Cotonou', 'nb_jours' => 2, 'montant_total' => 50000,
            'statut' => 'refusee', 'motif_refus' => 'Voiture en maintenance',
        ]);

        Sanctum::actingAs($client);

        $this->getJson('/api/locations/'.$location->id)
            ->assertOk()
            ->assertJsonPath('statut', 'refusee')
            ->assertJsonPath('motif_refus', 'Voiture en maintenance');
    }
}
