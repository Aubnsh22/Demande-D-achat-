@extends('layouts.app')

@section('content')
    <div class="alert alert-danger text-center py-5">
        <h1><i class="fas fa-ban"></i> Accès refusé</h1>
        <p>Vous n'avez pas les permissions nécessaires pour accéder à cette page.</p>
        <a href="{{ url()->previous() }}" class="btn btn-primary">Retour</a>
    </div>
@endsection