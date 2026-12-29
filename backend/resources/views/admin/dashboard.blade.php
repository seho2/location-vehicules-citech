@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
    <h1>Tableau de bord</h1>

    <div class="grille grille-4" style="margin-bottom: 20px;">
        <div class="stat">
            <div class="nombre">{{ $stats['total_vehicules'] }}</div>
            <div class="libelle">Voitures au total</div>
        </div>
        <div class="stat">
            <div class="nombre">{{ $stats['vehicules_disponibles'] }}</div>
            <div class="libelle">Voitures disponibles</div>
        </div>
        <div class="stat">
            <div class="nombre">{{ $stats['demandes_en_attente'] }}</div>
            <div class="libelle">Demandes en attente</div>
        </div>
        <div class="stat">
            <div class="nombre">{{ $stats['locations_en_cours'] }}</div>
            <div class="libelle">Locations en cours</div>
        </div>
    </div>

    <div class="carte">
        <h1 style="font-size: 17px;">Dernières demandes en attente</h1>
        @if ($dernieresDemandes->isEmpty())
            <p class="vide">Aucune demande en attente pour le moment.</p>
        @else
            <table>
                <thead>
                <tr>
                    <th>Client</th>
                    <th>Voiture</th>
                    <th>Dates</th>
                    <th>Montant</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($dernieresDemandes as $location)
                    <tr>
                        <td>{{ $location->user->nom_complet }}</td>
                        <td>{{ $location->vehicule->nom_complet }}</td>
                        <td>{{ $location->date_debut->format('d/m/Y') }} au {{ $location->date_fin->format('d/m/Y') }}</td>
                        <td>{{ number_format((float) $location->montant_total, 0, ',', ' ') }} FCFA</td>
                        <td><a class="btn btn-petit" href="{{ route('admin.locations.show', $location) }}">Voir</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
