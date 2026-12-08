<?php

namespace Tests\Feature;

use App\Models\Mesure;
use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MesureTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_client_peut_enregistrer_une_mesure(): void
    {
        $client = Utilisateur::factory()->client()->create();

        $this->actingAs($client)
            ->post(route('client.mesures.store'), [
                'semaine' => 2,
                'charge_totale' => 1500,
                'poids_kg' => 78.5,
            ])
            ->assertRedirect(route('client.tableau-de-bord'));

        $this->assertDatabaseHas('mesures', [
            'client_id' => $client->id,
            'semaine' => 2,
            'charge_totale' => 1500,
            'poids_kg' => 78.5,
        ]);
    }

    public function test_une_mesure_existante_est_mise_a_jour(): void
    {
        $client = Utilisateur::factory()->client()->create();
        Mesure::create([
            'client_id' => $client->id,
            'semaine' => 3,
            'charge_totale' => 1200,
        ]);

        $this->actingAs($client)
            ->post(route('client.mesures.store'), [
                'semaine' => 3,
                'charge_totale' => 1800,
            ]);

        $this->assertDatabaseCount('mesures', 1);
        $this->assertDatabaseHas('mesures', [
            'client_id' => $client->id,
            'semaine' => 3,
            'charge_totale' => 1800,
        ]);
    }

    public function test_une_mesure_doit_etre_valide(): void
    {
        $client = Utilisateur::factory()->client()->create();

        $this->actingAs($client)
            ->post(route('client.mesures.store'), [
                'semaine' => 0,
                'charge_totale' => -10,
            ])
            ->assertSessionHasErrors(['semaine', 'charge_totale']);

        $this->assertDatabaseCount('mesures', 0);
    }

    public function test_un_coach_ne_peut_pas_enregistrer_de_mesure(): void
    {
        $coach = Utilisateur::factory()->coach()->create();

        $this->actingAs($coach)
            ->post(route('client.mesures.store'), [
                'semaine' => 1,
                'charge_totale' => 900,
            ])
            ->assertForbidden();
    }
}
