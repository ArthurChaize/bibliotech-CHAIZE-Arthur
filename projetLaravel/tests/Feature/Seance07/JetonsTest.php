<?php

namespace Tests\Feature\Seance07;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('seance-07')]
class JetonsTest extends TestCase
{
    use RefreshDatabase;

    public function test_m5_un_utilisateur_peut_obtenir_un_jeton(): void
    {
        $adherent = $this->adherent();

        $this->postJson('/api/jetons', [
            'email' => $adherent->email,
            'password' => 'password',
            'appareil' => 'application mobile',
        ])
            ->assertCreated()
            ->assertJsonStructure(['jeton']);

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $adherent->id,
            'name' => 'application mobile',
        ]);
    }

    public function test_m5_les_identifiants_invalides_ont_le_meme_message(): void
    {
        $adherent = $this->adherent();
        $messagePourMauvaisMotDePasse = $this->postJson('/api/jetons', [
            'email' => $adherent->email,
            'password' => 'incorrect',
            'appareil' => 'application mobile',
        ])->assertUnprocessable()->json('message');

        $messagePourMauvaisEmail = $this->postJson('/api/jetons', [
            'email' => 'inconnu@example.test',
            'password' => 'incorrect',
            'appareil' => 'application mobile',
        ])->assertUnprocessable()->json('message');

        $this->assertSame($messagePourMauvaisMotDePasse, $messagePourMauvaisEmail);
    }

    public function test_m5_la_creation_de_jeton_est_limitee_a_cinq_essais_par_minute(): void
    {
        $donnees = [
            'email' => 'inconnu@example.test',
            'password' => 'incorrect',
            'appareil' => 'application mobile',
        ];

        for ($essai = 0; $essai < 5; $essai++) {
            $this->postJson('/api/jetons', $donnees)->assertUnprocessable();
        }

        $this->postJson('/api/jetons', $donnees)->assertTooManyRequests();
    }
}
