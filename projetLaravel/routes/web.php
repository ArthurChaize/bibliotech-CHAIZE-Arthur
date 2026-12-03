<?php

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\Auth\ConnexionController;
use App\Http\Controllers\Auth\InscriptionController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\EmpruntController;
use App\Http\Controllers\Gestion\CategorieController as GestionCategorieController;
use App\Http\Controllers\Gestion\LivreController as GestionLivreController;
use App\Http\Controllers\LivreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes web de BiblioTech
|--------------------------------------------------------------------------
| Chaque ligne associe une URL (et un verbe HTTP) à une action.
| ->name('…') donne un nom à la route : dans les vues on écrit
| route('livres.index') plutôt que '/livres' — si l'URL change, rien ne casse.
*/

Route::view('/contact', 'contact')->name('contact');

// Accueil
Route::get('/', [AccueilController::class, 'index'])->name('home');

// Page statique : pas besoin de contrôleur
Route::view('/about', 'about')->name('about');

// Authentification et inscription
Route::get('/connexion', [ConnexionController::class, 'create'])->middleware('guest')->name('login');
Route::post('/connexion', [ConnexionController::class, 'store'])->middleware(['guest', 'throttle:5,1'])->name('login.store');
Route::post('/deconnexion', [ConnexionController::class, 'destroy'])->middleware('auth')->name('logout');
Route::get('/inscription', [InscriptionController::class, 'create'])->middleware('guest')->name('register');
Route::post('/inscription', [InscriptionController::class, 'store'])->middleware('guest')->name('register.store');

// Catalogue public
Route::get('/livres', [LivreController::class, 'index'])->name('livres.index');
Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
Route::get('/auteurs/{auteur}', [AuteurController::class, 'show'])->name('auteurs.show');
Route::get('/nouveautes', [LivreController::class, 'nouveautes'])->name('livres.nouveautes');
Route::get('/livre/{id}', [LivreController::class, 'show'])->whereNumber('id')->name('livres.show');
Route::get('/recherche', [LivreController::class, 'search'])->name('livres.search');
Route::post('/livres/{livre}/emprunter', [EmpruntController::class, 'store'])
    ->middleware('auth')->name('livres.emprunter');
Route::get('/mes-emprunts', [EmpruntController::class, 'mes'])
    ->middleware('auth')->name('emprunts.mes');

// Démonstration : paramètre optionnel dans l'URL (séance 1)
Route::get('/demo/hello/{nom?}', function (string $nom = 'Étudiant') {
    return view('demo.hello', ['nom' => $nom]);
})->name('demo.hello');

Route::prefix('gestion')->name('gestion.')->middleware(['auth', 'role:bibliothecaire,admin'])->group(function () {
    Route::get('/emprunts/retards', [EmpruntController::class, 'retards'])->name('emprunts.retards');
    Route::post('/emprunts/{emprunt}/retour', [EmpruntController::class, 'retour'])->name('emprunts.retour');
    Route::resource('livres', GestionLivreController::class);
    Route::resource('categories', GestionCategorieController::class)
        ->except('show')
        ->parameters(['categories' => 'categorie']);
});
