@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Liste des produits</h2>

    <a href="{{ route('produits.create') }}" class="btn btn-success mb-3">Ajouter un produit</a>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prix</th>
            
        </tr>

        @foreach ($produits as $produit)
        <tr>
            <td>{{ $produit->id }}</td>
            <td>{{ $produit->nom }}</td>
            <td>{{ $produit->prix }}</td>
            
        </tr>
        @endforeach

    </table>

</div>
@endsection
