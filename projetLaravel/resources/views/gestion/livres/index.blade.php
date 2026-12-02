@extends('layouts.app', ['title' => 'Gestion des livres'])

@section('content')
<div class="container mt-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1>Gestion des livres</h1>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('gestion.livres.create') }}" class="btn btn-primary">Ajouter un livre</a>
        </div>
    </div>

    <form action="{{ route('gestion.livres.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
            <label for="q" class="visually-hidden">Titre ou auteur</label>
            <input id="q" type="search" name="q" value="{{ $query }}" class="form-control" placeholder="Titre ou auteur">
        </div>
        <div class="col-md-4">
            <label for="categorie" class="visually-hidden">Catégorie</label>
            <select id="categorie" name="categorie" class="form-select">
                <option value="">Toutes les catégories</option>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}" @selected($categorieSelectionnee == $categorie->id)>{{ $categorie->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary">Filtrer</button>
            <a href="{{ route('gestion.livres.index') }}" class="btn btn-outline-secondary">Effacer</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Catégorie</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($livres as $livre)
                    <tr>
                        <td><a href="{{ route('gestion.livres.show', $livre) }}">{{ $livre->titre }}</a></td>
                        <td>{{ $livre->auteur?->nom_complet ?? 'Auteur inconnu' }}</td>
                        <td>{{ $livre->categorie?->nom ?? 'Sans catégorie' }}</td>
                        <td>{{ $livre->disponible ? 'Disponible' : 'Emprunté' }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('gestion.livres.edit', $livre) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form action="{{ route('gestion.livres.destroy', $livre) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Retirer ce livre du catalogue ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Aucun livre à afficher</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $livres->links() }}
</div>
@endsection