<?php

namespace Tests\Feature;

use App\Models\Inscription;
use App\Models\Programme;
use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InscriptionClientTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_client_peut_rejoindre_un_programme(): void
    {
        $client = Utilisateur::factory()->client()->create();
        $programme = Programme::factory()->create();

        $this->actingAs($client)
            ->post(route('client.inscriptions.store', $programme))
            ->assertRedirect(route('client.tableau-de-bord'));

        $this->assertDatabaseHas('inscriptions', [
            'client_id' => $client->id,
            'programme_id' => $programme->id,
            'semaine_actuelle' => 1,
        ]);
    }

    public function test_un_client_ne_peut_pas_rejoindre_deux_fois_le_meme_programme(): void
    {
        $client = Utilisateur::factory()->client()->create();
        $programme = Programme::factory()->create();
        Inscription::factory()->create([
            'client_id' => $client->id,
            'programme_id' => $programme->id,
        ]);

        $this->actingAs($client)
            ->post(route('client.inscriptions.store', $programme))
            ->assertSessionHas('erreur');

        $this->assertDatabaseCount('inscriptions', 1);
    }

    public function test_un_client_peut_quitter_son_programme(): void
    {
        $inscription = Inscription::factory()->create();

        $this->actingAs($inscription->client)
            ->delete(route('client.inscriptions.destroy', $inscription))
            ->assertRedirect(route('client.tableau-de-bord'));

        $this->assertDatabaseMissing('inscriptions', ['id' => $inscription->id]);
    }

    public function test_un_client_ne_peut_pas_quitter_le_programme_d_un_autre(): void
    {
        $inscription = Inscription::factory()->create();
        $autreClient = Utilisateur::factory()->client()->create();

        $this->actingAs($autreClient)
            ->delete(route('client.inscriptions.destroy', $inscription))
            ->assertForbidden();

        $this->assertDatabaseHas('inscriptions', ['id' => $inscription->id]);
    }

    public function test_un_coach_ne_peut_pas_rejoindre_un_programme(): void
    {
        $coach = Utilisateur::factory()->coach()->create();
        $programme = Programme::factory()->create();

        $this->actingAs($coach)
            ->post(route('client.inscriptions.store', $programme))
            ->assertForbidden();
    }
}
