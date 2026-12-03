@extends('layouts.app', [
    'title' => 'Mes emprunts',
    'breadcrumbs' => [
        ['label' => 'Mes emprunts', 'url' => null],
    ],
])

@section('content')
<div class="container">
    <h1 class="h2 mb-4">Mes emprunts en cours</h1>

    @forelse ($emprunts as $emprunt)
        <div class="card mb-3">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h2 class="h5 mb-1">{{ $emprunt->livre->titre }}</h2>
                    <p class="mb-0">À rendre le {{ $emprunt->retour_prevu_le->format('d/m/Y') }}</p>
                </div>
                @if ($emprunt->retour_prevu_le->isPast() && ! $emprunt->retour_prevu_le->isToday())
                    <span class="badge bg-danger">En retard</span>
                @endif
            </div>
        </div>
    @empty
        <p>Vous n’avez aucun emprunt en cours.</p>
    @endforelse
</div>
@endsection
