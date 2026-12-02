@extends('layouts.app', ['title' => 'Page introuvable'])

@section('content')
<div class="container text-center py-5">
    <h1 class="display-1 fw-bold">404</h1>
    <p class="lead mb-4">La page demandée est introuvable.</p>
    <a href="{{ route('livres.index') }}" class="btn btn-primary">
        <i class="fas fa-book"></i> Accéder au catalogue
    </a>
</div>
@endsection
