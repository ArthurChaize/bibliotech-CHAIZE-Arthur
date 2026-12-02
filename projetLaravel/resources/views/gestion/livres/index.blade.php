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

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Catégorie</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($livres as $livre)
                    <tr>
                        <td><a href="{{ route('gestion.livres.show', $livre) }}">{{ $livre->titre }}</a></td>
                        <td>{{ $livre->auteur?->nom_complet ?? 'Auteur inconnu' }}</td>
                        <td>{{ $livre->categorie?->nom ?? 'Sans catégorie' }}</td>
                        <td>{{ $livre->disponible ? 'Disponible' : 'Emprunté' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Aucun livre à afficher</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $livres->links() }}
</div>
@endsection