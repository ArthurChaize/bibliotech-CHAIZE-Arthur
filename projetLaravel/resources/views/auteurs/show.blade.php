@extends('layouts.app', [
    'title' => $auteur->nom_complet,
    'breadcrumbs' => [
        ['label' => 'Catalogue', 'url' => route('livres.index')],
        ['label' => $auteur->nom_complet, 'url' => null],
    ],
])

@section('content')
<div class="container">
    <h1 class="fw-bold">{{ $auteur->nom_complet }}</h1>

    @if ($auteur->biographie)
        <p>{{ $auteur->biographie }}</p>
    @endif

    <h2 class="h4 mt-4">Livres</h2>
    <div class="row">
        @forelse ($auteur->livres as $livre)
            <div class="col-md-6 col-lg-4 mb-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Aucun livre associé à cet auteur.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
