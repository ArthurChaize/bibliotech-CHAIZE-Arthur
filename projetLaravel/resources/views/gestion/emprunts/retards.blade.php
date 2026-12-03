@extends('layouts.app', [
    'title' => 'Emprunts en retard',
    'breadcrumbs' => [
        ['label' => 'Gestion', 'url' => route('gestion.livres.index')],
        ['label' => 'Emprunts en retard', 'url' => null],
    ],
])

@section('content')
<div class="container">
    <h1 class="h2 mb-4">Emprunts en retard</h1>

    @forelse ($emprunts as $emprunt)
        <div class="card mb-3">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h2 class="h5 mb-1">{{ $emprunt->livre->titre }}</h2>
                    <p class="mb-0">
                        Emprunté par {{ $emprunt->user->name }} ·
                        À rendre le {{ $emprunt->retour_prevu_le->format('d/m/Y') }}
                    </p>
                </div>
                <form action="{{ route('gestion.emprunts.retour', $emprunt) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">Enregistrer le retour</button>
                </form>
            </div>
        </div>
    @empty
        <p>Aucun emprunt en retard.</p>
    @endforelse
</div>
@endsection
