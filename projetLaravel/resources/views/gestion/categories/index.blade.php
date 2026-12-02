@extends('layouts.app', ['title' => 'Gestion des catégories'])

@section('content')
<div class="container mt-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1>Gestion des catégories</h1>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('gestion.categories.create') }}" class="btn btn-primary">Ajouter une catégorie</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Slug</th>
                    <th>Couleur</th>
                    <th>Livres</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $categorie)
                    <tr>
                        <td>{{ $categorie->nom }}</td>
                        <td>{{ $categorie->slug }}</td>
                        <td><span class="badge" style="background-color: {{ $categorie->couleur }}">{{ $categorie->couleur }}</span></td>
                        <td>{{ $categorie->livres_count }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('gestion.categories.edit', $categorie) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                            <form action="{{ route('gestion.categories.destroy', $categorie) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        @disabled($categorie->livres_count > 0)
                                        @if ($categorie->livres_count > 0) title="Cette catégorie contient des livres" @endif>
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Aucune catégorie à afficher</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
