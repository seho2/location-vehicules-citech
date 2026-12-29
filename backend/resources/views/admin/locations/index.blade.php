@extends('layouts.admin')

@section('title', 'Demandes de location')

@section('content')
    <h1>Demandes de location</h1>

    <div class="carte">
        <form action="{{ route('admin.locations.index') }}" method="GET" class="filtres">
            <div>
                <label for="statut">Statut</label>
                <select id="statut" name="statut">
                    <option value="">Tous</option>
                    @foreach ($statuts as $code => $libelle)
                        <option value="{{ $code }}" @selected(request('statut') === $code)>{{ $libelle }}</option>
                    @endforeach
                </select>
            </div>
            <div style="min-width:auto;">
                <button type="submit" class="btn">Filtrer</button>
            </div>
        </form>

        @if ($locations->isEmpty())
            <p class="vide">Aucune demande.</p>
        @else
            <table>
                <thead>
                <tr>
                    <th>Client</th>
                    <th>Voiture</th>
                    <th>Dates</th>
                    <th>Jours</th>
                    <th>Montant</th>
                    <th>Statut</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($locations as $location)
                    <tr>
                        <td>{{ $location->user->nom_complet }}</td>
                        <td>{{ $location->vehicule->nom_complet }}</td>
                        <td>{{ $location->date_debut->format('d/m/Y') }} au {{ $location->date_fin->format('d/m/Y') }}</td>
                        <td>{{ $location->nb_jours }}</td>
                        <td>{{ number_format((float) $location->montant_total, 0, ',', ' ') }} FCFA</td>
                        <td><span class="badge badge-{{ $location->statut }}">{{ $location->libelle_statut }}</span></td>
                        <td><a class="btn btn-petit" href="{{ route('admin.locations.show', $location) }}">Voir</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
