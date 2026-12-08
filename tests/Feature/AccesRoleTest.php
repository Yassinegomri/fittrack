<?php

namespace Tests\Feature;

use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccesRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_client_ne_peut_pas_acceder_a_l_espace_coach(): void
    {
        $client = Utilisateur::factory()->client()->create();

        $this->actingAs($client)
            ->get(route('coach.tableau-de-bord'))
            ->assertForbidden();
    }

    public function test_un_client_ne_peut_pas_acceder_a_l_administration(): void
    {
        $client = Utilisateur::factory()->client()->create();

        $this->actingAs($client)
            ->get(route('admin.tableau-de-bord'))
            ->assertForbidden();
    }

    public function test_un_coach_ne_peut_pas_acceder_a_l_espace_client(): void
    {
        $coach = Utilisateur::factory()->coach()->create();

        $this->actingAs($coach)
            ->get(route('client.tableau-de-bord'))
            ->assertForbidden();
    }

    public function test_un_coach_ne_peut_pas_acceder_a_l_administration(): void
    {
        $coach = Utilisateur::factory()->coach()->create();

        $this->actingAs($coach)
            ->get(route('admin.abonnements.index'))
            ->assertForbidden();
    }

    public function test_un_admin_accede_a_l_administration(): void
    {
        $admin = Utilisateur::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.tableau-de-bord'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.utilisateurs.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.abonnements.index'))
            ->assertOk();
    }

    public function test_le_tableau_de_bord_redirige_selon_le_role(): void
    {
        $client = Utilisateur::factory()->client()->create();
        $coach = Utilisateur::factory()->coach()->create();
        $admin = Utilisateur::factory()->admin()->create();

        $this->actingAs($client)
            ->get(route('tableau-de-bord'))
            ->assertRedirect(route('client.tableau-de-bord'));

        $this->actingAs($coach)
            ->get(route('tableau-de-bord'))
            ->assertRedirect(route('coach.tableau-de-bord'));

        $this->actingAs($admin)
            ->get(route('tableau-de-bord'))
            ->assertRedirect(route('admin.tableau-de-bord'));
    }

    public function test_un_admin_peut_creer_un_compte_coach(): void
    {
        $admin = Utilisateur::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.utilisateurs.store'), [
                'name' => 'Nouveau Coach',
                'email' => 'nouveau.coach@fittrack.test',
                'password' => 'motdepasse',
                'password_confirmation' => 'motdepasse',
                'role' => 'coach',
                'specialite' => 'Préparation physique',
            ])
            ->assertRedirect(route('admin.utilisateurs.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'nouveau.coach@fittrack.test',
            'role' => 'coach',
        ]);

        $this->assertDatabaseHas('profils_coachs', [
            'specialite' => 'Préparation physique',
        ]);
    }
}
