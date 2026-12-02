@extends('layouts.app', [
    'title' => 'Nouveautés',
    'breadcrumbs' => [
        ['label' => 'Catalogue', 'url' => route('livres.index')],
        ['label' => 'Nouveautés', 'url' => null],
    ],
])

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
        <div>
            <h1 class="fw-bold mb-1"><i class="fas fa-star text-warning"></i> Nouveautés</h1>
            <p class="text-muted mb-0">Les {{ $total }} derniers livres disponibles entrés au catalogue</p>
        </div>
    </div>

    <div class="row">
        @forelse ($livres as $livre)
            <div class="col-md-6 col-lg-4 mb-4"><x-livre-card :livre="$livre" /></div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">Aucun nouveau livre disponible pour le moment.</div>
            </div>
        @endforelse
    </div>
</div>
@endsection
