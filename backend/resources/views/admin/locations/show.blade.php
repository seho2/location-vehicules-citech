@extends('layouts.admin')

@section('title', 'Demande #'.$location->id)

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h1 style="margin:0;">Demande #{{ $location->id }}</h1>
        <a class="btn btn-secondaire" href="{{ route('admin.locations.index') }}">Retour</a>
    </div>

    <div class="carte">
        <table>
            <tbody>
            <tr><th>Client</th><td>{{ $location->user->nom_complet }} ({{ $location->user->email }})</td></tr>
            <tr><th>Téléphone</th><td>{{ $location->user->telephone }}</td></tr>
            <tr><th>Voiture</th><td>{{ $location->vehicule->nom_complet }} - {{ $location->vehicule->immatriculation }} ({{ $location->vehicule->categorie->libelle }})</td></tr>
            <tr><th>Période</th><td>du {{ $location->date_debut->format('d/m/Y') }} au {{ $location->date_fin->format('d/m/Y') }}</td></tr>
            <tr><th>Nombre de jours</th><td>{{ $location->nb_jours }}</td></tr>
            <tr><th>Prix par jour</th><td>{{ number_format((float) $location->vehicule->prix_jour, 0, ',', ' ') }} FCFA</td></tr>
            <tr><th>Montant total</th><td><strong>{{ number_format((float) $location->montant_total, 0, ',', ' ') }} FCFA</strong></td></tr>
            <tr><th>Lieu de prise en charge</th><td>{{ $location->lieu_prise_en_charge }}</td></tr>
            <tr><th>Commentaire</th><td>{{ $location->commentaire ?: '-' }}</td></tr>
            <tr><th>Statut</th><td><span class="badge badge-{{ $location->statut }}">{{ $location->libelle_statut }}</span></td></tr>
            @if ($location->motif_refus)
                <tr><th>Motif du refus</th><td>{{ $location->motif_refus }}</td></tr>
            @endif
            </tbody>
        </table>
    </div>

    @if ($location->statut === 'en_attente')
        <div class="carte">
            <h1 style="font-size:17px;">Traiter la demande</h1>
            <div style="display:flex;gap:20px;flex-wrap:wrap;align-items:flex-start;">
                <form action="{{ route('admin.locations.accepter', $location) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">Accepter la demande</button>
                </form>

                <form action="{{ route('admin.locations.refuser', $location) }}" method="POST" style="flex:1;min-width:260px;">
                    @csrf
                    @method('PATCH')
                    <label for="motif_refus" style="margin-top:0;">Raison du refus</label>
                    <textarea id="motif_refus" name="motif_refus" rows="2" required>{{ old('motif_refus') }}</textarea>
                    @error('motif_refus') <div class="erreur">{{ $message }}</div> @enderror
                    <button type="submit" class="btn btn-danger" style="margin-top:8px;">Refuser la demande</button>
                </form>
            </div>
        </div>
    @elseif ($location->statut === 'validee')
        <div class="carte">
            <h1 style="font-size:17px;">Démarrer la location</h1>
            <p style="color:#6b7280;font-size:14px;">Quand la location commence, la voiture passe au statut « loué ».</p>
            <form action="{{ route('admin.locations.demarrer', $location) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-success">Démarrer la location</button>
            </form>
        </div>
    @elseif ($location->statut === 'en_cours')
        <div class="carte">
            <h1 style="font-size:17px;">Terminer la location</h1>
            <p style="color:#6b7280;font-size:14px;">Quand la location se termine, la voiture redevient « disponible ».</p>
            <form action="{{ route('admin.locations.terminer', $location) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn">Terminer la location</button>
            </form>
        </div>
    @endif
@endsection
