@extends('layouts.admin')

@section('title', 'Clients')

@section('content')
    <h1>Clients inscrits</h1>

    <div class="carte">
        @if ($clients->isEmpty())
            <p class="vide">Aucun client inscrit.</p>
        @else
            <table>
                <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Permis</th>
                    <th>Locations</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach ($clients as $client)
                    <tr>
                        <td><strong>{{ $client->nom_complet }}</strong></td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->telephone }}</td>
                        <td>{{ $client->numero_permis ?: '-' }}</td>
                        <td>{{ $client->locations_count }}</td>
                        <td><a class="btn btn-petit" href="{{ route('admin.clients.show', $client) }}">Voir</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
