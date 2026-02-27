@extends('layouts.app')

@section('content')
<h2>Créer une annonce</h2>

<form action="{{ route('annonces.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @include('annonce._form')

    <button class="btn btn-success">Enregistrer</button>
</form>
@endsection