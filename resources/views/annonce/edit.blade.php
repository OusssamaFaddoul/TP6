@extends('layouts.app')

@section('content')
<h2>Modifier l’annonce</h2>

<form action="{{ route('annonces.update', $annonce) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @include('annonce._form')

    <button class="btn btn-warning">Modifier</button>
</form>
@endsection