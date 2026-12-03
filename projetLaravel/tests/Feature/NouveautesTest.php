<?php

namespace Tests\Feature;

use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NouveautesTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_vitrine_affiche_seulement_six_livres_disponibles_recents(): void
    {
        $categorie = Categorie::factory()->create(['nom' => 'Roman']);

        for ($i = 1; $i <= 7; $i++) {
            Livre::factory()->create([
                'titre' => 'Disponible '.$i,
                'auteur' => 'Auteur '.$i,
                'categorie_id' => $categorie->id,
                'disponible' => true,
                'created_at' => now()->subMinutes(8 - $i),
                'updated_at' => now()->subMinutes(8 - $i),
            ]);
        }

        Livre::factory()->create([
            'titre' => 'Livre emprunté récent',
            'categorie_id' => $categorie->id,
            'disponible' => false,
            'created_at' => now()->addMinute(),
            'updated_at' => now()->addMinute(),
        ]);

        $this->get(route('livres.nouveautes'))
            ->assertOk()
            ->assertSee('Nouveautés')
            ->assertSee('Disponible 7')
            ->assertSee('Auteur 7')
            ->assertSee('Roman')
            ->assertDontSee('Livre emprunté récent')
            ->assertSee('Disponible 2');
    }

    public function test_le_menu_public_contient_le_lien_vers_les_nouveautes(): void
    {
        $this->get(route('home'))
            ->assertSee(route('livres.nouveautes'), false);
    }
}
