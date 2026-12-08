<?php

namespace Tests\Feature;

use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthentificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visiteur_peut_creer_un_compte_client(): void
    {
        $reponse = $this->post('/inscription', [
            'name' => 'Nouveau Membre',
            'email' => 'nouveau@fittrack.test',
            'password' => 'motdepasse',
            'password_confirmation' => 'motdepasse',
        ]);

        $reponse->assertRedirect(route('client.tableau-de-bord'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'nouveau@fittrack.test',
            'role' => 'client',
        ]);
    }

    public function test_l_inscription_valide_les_donnees(): void
    {
        $this->post('/inscription', [
            'name' => '',
            'email' => 'pas-un-email',
            'password' => 'court',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_un_client_est_redirige_vers_son_tableau_de_bord(): void
    {
        $client = Utilisateur::factory()->client()->create(['password' => 'motdepasse']);

        $this->post('/connexion', [
            'email' => $client->email,
            'password' => 'motdepasse',
        ])->assertRedirect(route('client.tableau-de-bord'));

        $this->assertAuthenticatedAs($client);
    }

    public function test_un_coach_est_redirige_vers_son_espace(): void
    {
        $coach = Utilisateur::factory()->coach()->create(['password' => 'motdepasse']);

        $this->post('/connexion', [
            'email' => $coach->email,
            'password' => 'motdepasse',
        ])->assertRedirect(route('coach.tableau-de-bord'));
    }

    public function test_un_admin_est_redirige_vers_l_administration(): void
    {
        $admin = Utilisateur::factory()->admin()->create(['password' => 'motdepasse']);

        $this->post('/connexion', [
            'email' => $admin->email,
            'password' => 'motdepasse',
        ])->assertRedirect(route('admin.tableau-de-bord'));
    }

    public function test_des_identifiants_incorrects_sont_refuses(): void
    {
        $client = Utilisateur::factory()->client()->create(['password' => 'motdepasse']);

        $this->post('/connexion', [
            'email' => $client->email,
            'password' => 'mauvais-mot-de-passe',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_un_utilisateur_peut_se_deconnecter(): void
    {
        $client = Utilisateur::factory()->client()->create();

        $this->actingAs($client)
            ->post('/deconnexion')
            ->assertRedirect(route('accueil'));

        $this->assertGuest();
    }

    public function test_un_visiteur_est_redirige_vers_la_connexion(): void
    {
        $this->get('/client/tableau-de-bord')
            ->assertRedirect(route('connexion'));
    }
}
