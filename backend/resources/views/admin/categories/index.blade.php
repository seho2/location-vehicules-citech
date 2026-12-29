@extends('layouts.admin')

@section('title', 'Catégories')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h1 style="margin:0;">Catégories</h1>
        <a class="btn" href="{{ route('admin.categories.create') }}">+ Ajouter une catégorie</a>
    </div>

    <div class="carte">
        @if ($categories->isEmpty())
            <p class="vide">Aucune catégorie.</p>
        @else
            <table>
                <thead>
                <tr>
                    <th>Libellé</th>
                    <th>Description</th>
                    <th>Voitures</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($categories as $categorie)
                    <tr>
                        <td><strong>{{ $categorie->libelle }}</strong></td>
                        <td>{{ $categorie->description }}</td>
                        <td>{{ $categorie->vehicules_count }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-petit btn-secondaire" href="{{ route('admin.categories.edit', $categorie) }}">Modifier</a>
                                <form action="{{ route('admin.categories.destroy', $categorie) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-petit btn-danger">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
