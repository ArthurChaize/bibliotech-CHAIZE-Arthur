<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategorieController extends Controller
{
    public function index(): View
    {
        return view('gestion.categories.index', [
            'categories' => Categorie::withCount('livres')->orderBy('nom')->get(),
        ]);
    }

    public function create(): View
    {
        return view('gestion.categories.create', ['categorie' => new Categorie()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $categorie = Categorie::create($this->donneesValidees($request));

        return redirect()->route('gestion.categories.index')
            ->with('success', "La catégorie « {$categorie->nom} » a été créée.");
    }

    public function edit(Categorie $categorie): View
    {
        return view('gestion.categories.edit', ['categorie' => $categorie]);
    }

    public function update(Request $request, Categorie $categorie): RedirectResponse
    {
        $categorie->update($this->donneesValidees($request, $categorie));

        return redirect()->route('gestion.categories.index')
            ->with('success', "La catégorie « {$categorie->nom} » a été modifiée.");
    }

    public function destroy(Categorie $categorie): RedirectResponse
    {
        if ($categorie->livres()->exists()) {
            return redirect()->route('gestion.categories.index')
                ->with('error', "La catégorie « {$categorie->nom} » contient encore des livres et ne peut pas être supprimée.");
        }

        $nom = $categorie->nom;
        $categorie->delete();

        return redirect()->route('gestion.categories.index')
            ->with('success', "La catégorie « {$nom} » a été supprimée.");
    }

    private function donneesValidees(Request $request, ?Categorie $categorie = null): array
    {
        $request->merge(['slug' => Str::slug((string) $request->input('nom'))]);

        return $request->validate([
            'nom' => ['required', 'string', 'max:255', Rule::unique('categories', 'nom')->ignore($categorie)],
            'slug' => ['required', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($categorie)],
            'couleur' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);
    }
}
