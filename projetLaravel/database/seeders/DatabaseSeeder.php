<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan db:seed  (ou  php artisan migrate:fresh --seed)
     * L'ordre compte : les livres ont besoin des catégories et des auteurs.
     */
    public function run(): void
    {
        $this->call([
            CategorieSeeder::class,
            LivreSeeder::class,
        ]);

        foreach ([
            'admin' => ['Admin BiblioTech', 'admin@bibliotech.test'],
            'bibliothecaire' => ['Bibliothécaire BiblioTech', 'bibliothecaire@bibliotech.test'],
            'adherent' => ['Adhérent BiblioTech', 'adherent@bibliotech.test'],
        ] as $role => [$name, $email]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password'],
            );
            $user->forceFill(['role' => $role])->save();
        }
    }
}
