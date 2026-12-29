@extends('layouts.admin')

@section('title', $client->nom_complet)

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h1 style="margin:0;">{{ $client->nom_complet }}</h1>
        <a class="btn btn-secondaire" href="{{ route('admin.clients.index') }}">Retour</a>
    </div>

    <div class="carte">
        <table>
            <tbody>
            <tr><th>Email</th><td>{{ $client->email }}</td></tr>
            <tr><th>Téléphone</th><td>{{ $client->telephone }}</td></tr>
            <tr><th>Numéro de permis</th><td>{{ $client->numero_permis ?: '-' }}</td></tr>
            <tr><th>Inscrit le</th><td>{{ $client->created_at->format('d/m/Y') }}</td></tr>
            </tbody>
        </table>
    </div>

    <div class="carte">
        <h1 style="font-size:17px;">Locations du client</h1>
        @if ($client->locations->isEmpty())
            <p class="vide">Ce client n'a encore aucune location.</p>
        @else
            <table>
                <thead>
                <tr><th>Voiture</th><th>Dates</th><th>Montant</th><th>Statut</th><th></th></tr>
                </thead>
                <tbody>
                @foreach ($client->locations as $location)
                    <tr>
                        <td>{{ $location->vehicule->nom_complet }}</td>
                        <td>{{ $location->date_debut->format('d/m/Y') }} au {{ $location->date_fin->format('d/m/Y') }}</td>
                        <td>{{ number_format((float) $location->montant_total, 0, ',', ' ') }} FCFA</td>
                        <td><span class="badge badge-{{ $location->statut }}">{{ $location->libelle_statut }}</span></td>
                        <td><a class="btn btn-petit btn-secondaire" href="{{ route('admin.locations.show', $location) }}">Voir</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
