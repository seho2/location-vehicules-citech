@extends('layouts.admin')

@section('title', $categorie->exists ? 'Modifier une catégorie' : 'Ajouter une catégorie')

@section('content')
    <h1>{{ $categorie->exists ? 'Modifier la catégorie' : 'Ajouter une catégorie' }}</h1>

    <div class="carte">
        <form action="{{ $categorie->exists ? route('admin.categories.update', $categorie) : route('admin.categories.store') }}" method="POST">
            @csrf
            @if ($categorie->exists)
                @method('PUT')
            @endif

            <label for="libelle">Libellé</label>
            <input id="libelle" type="text" name="libelle" value="{{ old('libelle', $categorie->libelle) }}" required>
            @error('libelle') <div class="erreur">{{ $message }}</div> @enderror

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3">{{ old('description', $categorie->description) }}</textarea>
            @error('description') <div class="erreur">{{ $message }}</div> @enderror

            <div style="margin-top:20px;display:flex;gap:10px;">
                <button type="submit" class="btn">Enregistrer</button>
                <a class="btn btn-secondaire" href="{{ route('admin.categories.index') }}">Annuler</a>
            </div>
        </form>
    </div>
@endsection
