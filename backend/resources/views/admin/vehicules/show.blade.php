@extends('layouts.admin')

@section('title', $vehicule->nom_complet)

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h1 style="margin:0;">{{ $vehicule->nom_complet }}</h1>
        <div class="actions">
            <a class="btn" href="{{ route('admin.vehicules.edit', $vehicule) }}">Modifier</a>
            <a class="btn btn-secondaire" href="{{ route('admin.vehicules.index') }}">Retour</a>
        </div>
    </div>

    <div class="carte">
        @if ($vehicule->photo_url)
            <img src="{{ $vehicule->photo_url }}" alt="{{ $vehicule->nom_complet }}" style="max-width:420px;width:100%;border-radius:10px;margin-bottom:16px;">
        @endif

        <table>
            <tbody>
            <tr><th>Marque</th><td>{{ $vehicule->marque }}</td></tr>
            <tr><th>Modèle</th><td>{{ $vehicule->modele }}</td></tr>
            <tr><th>Immatriculation</th><td>{{ $vehicule->immatriculation }}</td></tr>
            <tr><th>Catégorie</th><td>{{ $vehicule->categorie->libelle }}</td></tr>
            <tr><th>Année</th><td>{{ $vehicule->annee }}</td></tr>
            <tr><th>Carburant</th><td>{{ ucfirst($vehicule->carburant) }}</td></tr>
            <tr><th>Boîte</th><td>{{ ucfirst($vehicule->boite) }}</td></tr>
            <tr><th>Places</th><td>{{ $vehicule->nb_places }}</td></tr>
            <tr><th>Prix par jour</th><td>{{ number_format((float) $vehicule->prix_jour, 0, ',', ' ') }} FCFA</td></tr>
            <tr><th>Statut</th><td><span class="badge badge-{{ $vehicule->statut }}">{{ ucfirst($vehicule->statut) }}</span></td></tr>
            </tbody>
        </table>
    </div>

    <div class="carte">
        <h1 style="font-size:17px;">Locations de cette voiture</h1>
        @if ($vehicule->locations->isEmpty())
            <p class="vide">Aucune location pour cette voiture.</p>
        @else
            <table>
                <thead>
                <tr><th>Client</th><th>Dates</th><th>Statut</th><th></th></tr>
                </thead>
                <tbody>
                @foreach ($vehicule->locations as $location)
                    <tr>
                        <td>{{ $location->user->nom_complet }}</td>
                        <td>{{ $location->date_debut->format('d/m/Y') }} au {{ $location->date_fin->format('d/m/Y') }}</td>
                        <td><span class="badge badge-{{ $location->statut }}">{{ $location->libelle_statut }}</span></td>
                        <td><a class="btn btn-petit btn-secondaire" href="{{ route('admin.locations.show', $location) }}">Voir</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
