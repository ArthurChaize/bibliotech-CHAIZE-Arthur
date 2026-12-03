<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Http\Requests\LivreRequest;
use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LivreController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $categorie = $request->query('categorie');

        $livres = Livre::with(['auteur', 'categorie'])
            ->when($query !== '', fn ($builder) => $builder->recherche($query))
            ->when($categorie !== null && $categorie !== '', fn ($builder) => $builder->where('categorie_id', $categorie))
            ->orderBy('titre')
            ->paginate(15)
            ->withQueryString();

        return view('gestion.livres.index', [
            'livres' => $livres,
            'categories' => Categorie::orderBy('nom')->get(),
            'query' => $query,
            'categorieSelectionnee' => $categorie,
        ]);
    }

    public function create(): View
    {
        return view('gestion.livres.create', [
            'livre' => new Livre(),
            'auteurs' => Auteur::orderBy('nom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function store(LivreRequest $request): RedirectResponse
    {
        $donnees = $request->validated();
        $donnees['disponible'] = $request->boolean('disponible');

        $livre = Livre::create($donnees);

        return redirect()->route('gestion.livres.index')
            ->with('success', "« {$livre->titre} » a été ajouté.");
    }

    public function show(Livre $livre): View
    {
        $livre->load(['auteur', 'categorie']);

        return view('gestion.livres.show', ['livre' => $livre]);
    }

    public function edit(Livre $livre): View
    {
        return view('gestion.livres.edit', [
            'livre' => $livre,
            'auteurs' => Auteur::orderBy('nom')->get(),
            'categories' => Categorie::orderBy('nom')->get(),
        ]);
    }

    public function update(LivreRequest $request, Livre $livre): RedirectResponse
    {
        $donnees = $request->validated();
        $donnees['disponible'] = $request->boolean('disponible');
        $livre->update($donnees);

        return redirect()->route('gestion.livres.index')
            ->with('success', "« {$livre->titre} » a été modifié.");
    }

    public function destroy(Livre $livre): RedirectResponse
    {
        $titre = $livre->titre;
        $livre->delete();

        return redirect()->route('gestion.livres.index')
            ->with('success', "« {$titre} » a été supprimé.");
    }
}