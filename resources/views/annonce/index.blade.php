@extends('layouts.app')

@section('content')
<h2>Liste des annonces</h2>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('annonces.create') }}" class="btn btn-primary mb-2">Nouvelle annonce</a>

<table class="table table-bordered">
<tr>
    <th>Titre</th>
    <th>Ville</th>
    <th>Prix</th>
    <th>photo</th>
    <th>Action</th>
</tr>

@foreach($annonces as $a)
<tr>
    <td>{{ $a->titre }}</td>
    <td>{{ $a->ville }}</td>
    <td>{{ $a->prix }}</td>
    <td><img src="{{ asset('storage/'.$a->photo) }}" width="120"></td>
    <td>
        <a href="{{ route('annonces.show',$a) }}" class="btn btn-info">Afficher</a>
        <a href="{{ route('annonces.edit',$a) }}" class="btn btn-warning">Modifier</a>

        <form action="{{ route('annonces.destroy',$a) }}" method="POST" enctype="multipart/form-data" style="display:inline"
              onsubmit="return confirm('Confirmer la suppression ?')">
            @csrf @method('DELETE')
            <button class="btn btn-danger">Supprimer</button>
        </form>
    </td>
</tr>
@endforeach
</table>
@endsection