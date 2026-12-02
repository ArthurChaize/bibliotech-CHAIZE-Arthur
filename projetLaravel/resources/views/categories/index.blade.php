@extends('layouts.app', [
    'title' => 'Catégories',
    'breadcrumbs' => [['label' => 'Catégories', 'url' => null]],
])

@section('content')
<div class="container">
    <h1 class="fw-bold mb-4">Catégories</h1>

    <div class="row">
        @forelse($categories as $categorie)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5 card-title">{{ $categorie->nom }}</h2>
                        @if($categorie->description)
                            <p class="card-text text-muted">{{ $categorie->description }}</p>
                        @endif
                        <p class="card-text mb-0">{{ $categorie->livres_count }} livre(s)</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">Aucune catégorie active pour le moment.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
