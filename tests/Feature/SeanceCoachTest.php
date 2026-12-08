<?php

namespace Tests\Feature;

use App\Models\Inscription;
use App\Models\Programme;
use App\Models\Seance;
use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeanceCoachTest extends TestCase
{
    use RefreshDatabase;

    private function clientDuCoach(Utilisateur $coach): Utilisateur
    {
        $programme = Programme::factory()->for($coach, 'coach')->create();
        $client = Utilisateur::factory()->client()->create();
        Inscription::factory()->create([
            'client_id' => $client->id,
            'programme_id' => $programme->id,
        ]);

        return $client;
    }

    public function test_un_coach_peut_planifier_une_seance(): void
    {
        $coach = Utilisateur::factory()->coach()->create();
        $client = $this->clientDuCoach($coach);

        $this->actingAs($coach)
            ->post(route('coach.seances.store'), [
                'client_id' => $client->id,
                'titre' => 'Haut du corps — force',
                'planifiee_le' => now()->addDay()->format('Y-m-d H:i:s'),
                'duree_minutes' => 60,
            ])
            ->assertRedirect(route('coach.seances.index'));

        $this->assertDatabaseHas('seances', [
            'coach_id' => $coach->id,
            'client_id' => $client->id,
            'titre' => 'Haut du corps — force',
        ]);
    }

    public function test_un_coach_ne_peut_pas_planifier_pour_un_client_exterieur(): void
    {
        $coach = Utilisateur::factory()->coach()->create();
        $clientExterieur = Utilisateur::factory()->client()->create();

        $this->actingAs($coach)
            ->post(route('coach.seances.store'), [
                'client_id' => $clientExterieur->id,
                'titre' => 'Séance',
                'planifiee_le' => now()->addDay()->format('Y-m-d H:i:s'),
                'duree_minutes' => 45,
            ])
            ->assertSessionHasErrors('client_id');

        $this->assertDatabaseCount('seances', 0);
    }

    public function test_une_seance_doit_etre_planifiee_dans_le_futur(): void
    {
        $coach = Utilisateur::factory()->coach()->create();
        $client = $this->clientDuCoach($coach);

        $this->actingAs($coach)
            ->post(route('coach.seances.store'), [
                'client_id' => $client->id,
                'titre' => 'Séance passée',
                'planifiee_le' => now()->subDay()->format('Y-m-d H:i:s'),
                'duree_minutes' => 45,
            ])
            ->assertSessionHasErrors('planifiee_le');
    }

    public function test_un_coach_peut_terminer_sa_seance(): void
    {
        $coach = Utilisateur::factory()->coach()->create();
        $client = $this->clientDuCoach($coach);
        $seance = Seance::create([
            'coach_id' => $coach->id,
            'client_id' => $client->id,
            'titre' => 'Séance',
            'planifiee_le' => now()->addDay(),
            'duree_minutes' => 60,
            'terminee' => false,
        ]);

        $this->actingAs($coach)
            ->patch(route('coach.seances.terminer', $seance))
            ->assertRedirect(route('coach.seances.index'));

        $this->assertTrue($seance->fresh()->terminee);
    }

    public function test_un_coach_ne_peut_pas_terminer_la_seance_d_un_autre(): void
    {
        $seance = Seance::create([
            'coach_id' => Utilisateur::factory()->coach()->create()->id,
            'client_id' => Utilisateur::factory()->client()->create()->id,
            'titre' => 'Séance',
            'planifiee_le' => now()->addDay(),
            'duree_minutes' => 60,
            'terminee' => false,
        ]);

        $coach = Utilisateur::factory()->coach()->create();

        $this->actingAs($coach)
            ->patch(route('coach.seances.terminer', $seance))
            ->assertForbidden();
    }

    public function test_un_coach_peut_annuler_sa_seance(): void
    {
        $coach = Utilisateur::factory()->coach()->create();
        $client = $this->clientDuCoach($coach);
        $seance = Seance::create([
            'coach_id' => $coach->id,
            'client_id' => $client->id,
            'titre' => 'Séance',
            'planifiee_le' => now()->addDay(),
            'duree_minutes' => 60,
            'terminee' => false,
        ]);

        $this->actingAs($coach)
            ->delete(route('coach.seances.destroy', $seance))
            ->assertRedirect(route('coach.seances.index'));

        $this->assertDatabaseMissing('seances', ['id' => $seance->id]);
    }
}
