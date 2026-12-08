<?php

namespace Tests\Feature;

use App\Models\Programme;
use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_client_peut_obtenir_un_jeton_api(): void
    {
        $client = Utilisateur::factory()->client()->create(['password' => 'motdepasse']);

        $this->postJson('/api/connexion', [
            'email' => $client->email,
            'password' => 'motdepasse',
        ])
            ->assertOk()
            ->assertJsonStructure(['token', 'utilisateur' => ['id', 'name', 'email', 'role']]);

        $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    public function test_une_connexion_api_invalide_est_refusee(): void
    {
        $client = Utilisateur::factory()->client()->create(['password' => 'motdepasse']);

        $this->postJson('/api/connexion', [
            'email' => $client->email,
            'password' => 'mauvais',
        ])->assertStatus(422);
    }

    public function test_le_catalogue_api_est_public(): void
    {
        Programme::factory()->create(['titre' => 'Cardio 10 km']);

        $this->getJson('/api/programmes')
            ->assertOk()
            ->assertJsonPath('data.0.titre', 'Cardio 10 km');
    }

    public function test_le_profil_api_requiert_un_jeton(): void
    {
        $this->getJson('/api/profil')->assertUnauthorized();
    }

    public function test_un_client_peut_gerer_ses_mesures_via_l_api(): void
    {
        $client = Utilisateur::factory()->client()->create();
        Sanctum::actingAs($client);

        $this->postJson('/api/mesures', [
            'semaine' => 4,
            'charge_totale' => 2000,
            'poids_kg' => 80.2,
        ])->assertCreated();

        $this->getJson('/api/mesures')
            ->assertOk()
            ->assertJsonPath('data.0.semaine', 4)
            ->assertJsonPath('data.0.charge_totale', 2000);
    }

    public function test_un_client_ne_peut_pas_creer_de_programme_via_l_api(): void
    {
        $client = Utilisateur::factory()->client()->create();
        Sanctum::actingAs($client);

        $this->postJson('/api/programmes', [
            'titre' => 'Programme interdit',
            'niveau' => 'Débutant',
            'semaines' => 6,
            'seances_par_semaine' => 3,
            'description' => 'Ce programme ne devrait jamais être créé par un client.',
        ])->assertForbidden();
    }

    public function test_un_coach_peut_creer_un_programme_via_l_api(): void
    {
        $coach = Utilisateur::factory()->coach()->create();
        Sanctum::actingAs($coach);

        $this->postJson('/api/programmes', [
            'titre' => 'Programme API complet',
            'niveau' => 'Avancé',
            'semaines' => 10,
            'seances_par_semaine' => 5,
            'description' => 'Un programme créé depuis l’API par un coach authentifié.',
        ])->assertCreated();

        $this->assertDatabaseHas('programmes', [
            'titre' => 'Programme API complet',
            'coach_id' => $coach->id,
        ]);
    }
}
