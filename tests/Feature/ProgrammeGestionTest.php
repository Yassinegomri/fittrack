<?php

namespace Tests\Feature;

use App\Models\Programme;
use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgrammeGestionTest extends TestCase
{
    use RefreshDatabase;

    private function donneesValides(array $surcharges = []): array
    {
        return array_merge([
            'titre' => 'Programme force et mobilité',
            'niveau' => 'Intermédiaire',
            'semaines' => 8,
            'seances_par_semaine' => 4,
            'description' => 'Un programme progressif mêlant force, gainage et mobilité pour progresser en sécurité.',
        ], $surcharges);
    }

    public function test_un_coach_peut_creer_un_programme(): void
    {
        $coach = Utilisateur::factory()->coach()->create();

        $this->actingAs($coach)
            ->post(route('coach.programmes.store'), $this->donneesValides())
            ->assertRedirect(route('coach.programmes.index'));

        $this->assertDatabaseHas('programmes', [
            'titre' => 'Programme force et mobilité',
            'coach_id' => $coach->id,
        ]);
    }

    public function test_un_programme_doit_etre_valide(): void
    {
        $coach = Utilisateur::factory()->coach()->create();

        $this->actingAs($coach)
            ->post(route('coach.programmes.store'), $this->donneesValides([
                'titre' => 'Top',
                'niveau' => 'Extrême',
                'semaines' => 99,
                'description' => 'Trop court',
            ]))
            ->assertSessionHasErrors(['titre', 'niveau', 'semaines', 'description']);

        $this->assertDatabaseCount('programmes', 0);
    }

    public function test_un_client_ne_peut_pas_creer_de_programme(): void
    {
        $client = Utilisateur::factory()->client()->create();

        $this->actingAs($client)
            ->get(route('coach.programmes.create'))
            ->assertForbidden();
    }

    public function test_un_coach_peut_modifier_son_programme(): void
    {
        $coach = Utilisateur::factory()->coach()->create();
        $programme = Programme::factory()->for($coach, 'coach')->create();

        $this->actingAs($coach)
            ->put(route('coach.programmes.update', $programme), $this->donneesValides([
                'titre' => 'Titre mis à jour',
            ]))
            ->assertRedirect(route('coach.programmes.index'));

        $this->assertDatabaseHas('programmes', [
            'id' => $programme->id,
            'titre' => 'Titre mis à jour',
        ]);
    }

    public function test_un_coach_ne_peut_pas_modifier_le_programme_d_un_autre(): void
    {
        $coach = Utilisateur::factory()->coach()->create();
        $autreCoach = Utilisateur::factory()->coach()->create();
        $programme = Programme::factory()->for($autreCoach, 'coach')->create();

        $this->actingAs($coach)
            ->put(route('coach.programmes.update', $programme), $this->donneesValides())
            ->assertForbidden();
    }

    public function test_un_coach_peut_supprimer_son_programme(): void
    {
        $coach = Utilisateur::factory()->coach()->create();
        $programme = Programme::factory()->for($coach, 'coach')->create();

        $this->actingAs($coach)
            ->delete(route('coach.programmes.destroy', $programme))
            ->assertRedirect(route('coach.programmes.index'));

        $this->assertDatabaseMissing('programmes', ['id' => $programme->id]);
    }

    public function test_un_coach_ne_peut_pas_supprimer_le_programme_d_un_autre(): void
    {
        $coach = Utilisateur::factory()->coach()->create();
        $programme = Programme::factory()->create();

        $this->actingAs($coach)
            ->delete(route('coach.programmes.destroy', $programme))
            ->assertForbidden();
    }
}
