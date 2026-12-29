@extends('layouts.admin')

@section('title', 'Voitures')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h1 style="margin:0;">Voitures</h1>
        <a class="btn" href="{{ route('admin.vehicules.create') }}">+ Ajouter une voiture</a>
    </div>

    <div class="carte">
        <form action="{{ route('admin.vehicules.index') }}" method="GET" class="filtres">
            <div>
                <label for="search">Recherche</label>
                <input id="search" type="text" name="search" value="{{ request('search') }}" placeholder="Marque, modèle...">
            </div>
            <div>
                <label for="categorie_id">Catégorie</label>
                <select id="categorie_id" name="categorie_id">
                    <option value="">Toutes</option>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id }}" @selected((string) request('categorie_id') === (string) $categorie->id)>{{ $categorie->libelle }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="statut">Statut</label>
                <select id="statut" name="statut">
                    <option value="">Tous</option>
                    <option value="disponible" @selected(request('statut') === 'disponible')>Disponible</option>
                    <option value="loue" @selected(request('statut') === 'loue')>Loué</option>
                    <option value="maintenance" @selected(request('statut') === 'maintenance')>Maintenance</option>
                </select>
            </div>
            <div style="min-width:auto;">
                <button type="submit" class="btn">Filtrer</button>
                <a class="btn btn-secondaire" href="{{ route('admin.vehicules.index') }}">Réinitialiser</a>
            </div>
        </form>

        @if ($vehicules->isEmpty())
            <p class="vide">Aucune voiture trouvée.</p>
        @else
            <table>
                <thead>
                <tr>
                    <th>Photo</th>
                    <th>Voiture</th>
                    <th>Immatriculation</th>
                    <th>Catégorie</th>
                    <th>Prix / jour</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($vehicules as $vehicule)
                    <tr>
                        <td>
                            @if ($vehicule->photo_url)
                                <img class="photo-mini" src="{{ $vehicule->photo_url }}" alt="{{ $vehicule->nom_complet }}">
                            @else
                                <div class="photo-mini"></div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $vehicule->nom_complet }}</strong><br>
                            <small style="color:#6b7280;">{{ $vehicule->annee }} - {{ $vehicule->carburant }}</small>
                        </td>
                        <td>{{ $vehicule->immatriculation }}</td>
                        <td>{{ $vehicule->categorie->libelle }}</td>
                        <td>{{ number_format((float) $vehicule->prix_jour, 0, ',', ' ') }} FCFA</td>
                        <td><span class="badge badge-{{ $vehicule->statut }}">{{ ucfirst($vehicule->statut) }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-petit btn-secondaire" href="{{ route('admin.vehicules.show', $vehicule) }}">Voir</a>
                                <a class="btn btn-petit" href="{{ route('admin.vehicules.edit', $vehicule) }}">Modifier</a>
                                <form action="{{ route('admin.vehicules.destroy', $vehicule) }}" method="POST" onsubmit="return confirm('Supprimer cette voiture ?');">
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
