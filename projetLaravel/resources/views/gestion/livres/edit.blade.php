@extends('layouts.app', ['title' => 'Modifier un livre'])

@section('content')
<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1>Modifier un livre</h1>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('gestion.livres.update', $livre) }}" method="POST">
                @csrf
                @method('PUT')
                @include('gestion.livres._formulaire')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="{{ route('gestion.livres.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
