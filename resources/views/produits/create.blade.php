@extends('layouts.app')

@section('content')
<div class="container">

    <h2>Ajouter un produit</h2>

    <form action="{{ route('produits.store') }}" method="POST">
        @csrf

        <label>Nom :</label>
        <input type="text" name="nom" class="form-control">

        <label>Prix :</label>
        <input type="number" name="prix" class="form-control">

        <label>Description :</label>
        <textarea name="description" class="form-control"></textarea>

        <button class="btn btn-success mt-3">Ajouter</button>
    </form>

</div>
@endsection
