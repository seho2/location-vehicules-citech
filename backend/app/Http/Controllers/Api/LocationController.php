<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Vehicule;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $locations = $request->user()->locations()
            ->with(['vehicule.categorie'])
            ->orderByDesc('id')
            ->get();

        return response()->json($locations);
    }

    public function show(Request $request, string $id)
    {
        $location = $request->user()->locations()
            ->with(['vehicule.categorie'])
            ->findOrFail($id);

        return response()->json($location);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'vehicule_id' => ['required', 'integer', 'exists:vehicules,id'],
            'date_debut' => ['required', 'date', 'after_or_equal:today'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'lieu_prise_en_charge' => ['required', 'string', 'max:255'],
            'commentaire' => ['nullable', 'string'],
        ]);

        $vehicule = Vehicule::findOrFail($donnees['vehicule_id']);

        if ($vehicule->statut !== Vehicule::STATUT_DISPONIBLE) {
            throw ValidationException::withMessages([
                'vehicule_id' => ['Cette voiture n\'est pas disponible.'],
            ]);
        }

        $chevauche = Location::query()
            ->where('vehicule_id', $vehicule->id)
            ->whereIn('statut', Location::STATUTS_RESERVANTS)
            ->where('date_debut', '<=', $donnees['date_fin'])
            ->where('date_fin', '>=', $donnees['date_debut'])
            ->exists();

        if ($chevauche) {
            throw ValidationException::withMessages([
                'vehicule_id' => ['Cette voiture est déjà réservée sur ces dates.'],
            ]);
        }

        $nbJours = Location::calculerNbJours($donnees['date_debut'], $donnees['date_fin']);
        $montant = Location::calculerMontantTotal($nbJours, $vehicule->prix_jour);

        // Le téléphone n'envoie jamais le prix ni le statut : Laravel les calcule.
        $location = Location::create([
            'user_id' => $request->user()->id,
            'vehicule_id' => $vehicule->id,
            'date_debut' => $donnees['date_debut'],
            'date_fin' => $donnees['date_fin'],
            'lieu_prise_en_charge' => $donnees['lieu_prise_en_charge'],
            'commentaire' => $donnees['commentaire'] ?? null,
            'nb_jours' => $nbJours,
            'montant_total' => $montant,
            'statut' => Location::STATUT_EN_ATTENTE,
        ]);

        return response()->json($location->load('vehicule.categorie'), 201);
    }

    public function annuler(Request $request, string $id)
    {
        $location = $request->user()->locations()->findOrFail($id);

        if (! $location->estAnnulable()) {
            throw ValidationException::withMessages([
                'statut' => ['Seule une demande en attente peut être annulée.'],
            ]);
        }

        $location->update(['statut' => Location::STATUT_ANNULEE]);

        return response()->json($location);
    }
}
