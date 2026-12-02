@extends('layouts.app', ['title' => $livre->titre])

@section('content')
<div class="container mt-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1>{{ $livre->titre }}</h1>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('gestion.livres.index') }}" class="btn btn-secondary">Retour à la liste</a>
        </div>
    </div>

    <dl class="row">
        <dt class="col-sm-3">Auteur</dt>
        <dd class="col-sm-9">{{ $livre->auteur?->nom_complet ?? 'Auteur inconnu' }}</dd>
        <dt class="col-sm-3">Catégorie</dt>
        <dd class="col-sm-9">{{ $livre->categorie?->nom ?? 'Sans catégorie' }}</dd>
        <dt class="col-sm-3">Statut</dt>
        <dd class="col-sm-9">{{ $livre->disponible ? 'Disponible' : 'Emprunté' }}</dd>
    </dl>
</div>
@endsection