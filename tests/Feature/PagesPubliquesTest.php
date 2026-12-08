<?php

namespace Tests\Feature;

use App\Models\Programme;
use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesPubliquesTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_accueil_affiche_les_programmes_et_les_coachs(): void
    {
        $coach = Utilisateur::factory()->coach()->create(['name' => 'Sarah Lambert']);
        $coach->profilCoach()->create(['specialite' => 'Musculation', 'note' => 4.9]);
        Programme::factory()->for($coach, 'coach')->create(['titre' => 'Prise de masse 12 semaines']);

        $this->get('/')
            ->assertOk()
            ->assertSee('FitTrack')
            ->assertSee('Prise de masse 12 semaines')
            ->assertSee('Sarah Lambert');
    }

    public function test_le_catalogue_public_est_accessible(): void
    {
        Programme::factory()->create(['titre' => 'Cardio 10 km']);

        $this->get('/programmes')
            ->assertOk()
            ->assertSee('Cardio 10 km');
    }

    public function test_la_page_des_coachs_liste_les_coachs(): void
    {
        $coach = Utilisateur::factory()->coach()->create(['name' => 'Karim Benali']);
        $coach->profilCoach()->create(['specialite' => 'Cardio', 'note' => 4.8]);

        $this->get('/coachs')
            ->assertOk()
            ->assertSee('Karim Benali')
            ->assertSee('Cardio');
    }

    public function test_la_page_a_propos_est_accessible(): void
    {
        $this->get('/a-propos')
            ->assertOk()
            ->assertSee('Notre mission');
    }

    public function test_une_fiche_programme_est_accessible_au_public(): void
    {
        $programme = Programme::factory()->create(['titre' => 'Mobilité du matin']);

        $this->get(route('programmes.show', $programme))
            ->assertOk()
            ->assertSee('Mobilité du matin')
            ->assertSee('Se connecter pour rejoindre');
    }
}
