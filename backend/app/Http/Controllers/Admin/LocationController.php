<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Vehicule;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::with(['user', 'vehicule'])->orderByDesc('id');

        if ($request->filled('statut')) {
            $query->where('statut', $request->input('statut'));
        }

        $locations = $query->get();

        return view('admin.locations.index', [
            'locations' => $locations,
            'statuts' => Location::LIBELLES_STATUTS,
        ]);
    }

    public function show(Location $location)
    {
        $location->load(['user', 'vehicule.categorie']);

        return view('admin.locations.show', compact('location'));
    }

    public function accepter(Location $location)
    {
        if ($location->statut !== Location::STATUT_EN_ATTENTE) {
            return back()->with('erreur', 'Seule une demande en attente peut être acceptée.');
        }

        $chevauche = Location::where('vehicule_id', $location->vehicule_id)
            ->where('id', '!=', $location->id)
            ->whereIn('statut', Location::STATUTS_RESERVANTS)
            ->where('date_debut', '<=', $location->date_fin)
            ->where('date_fin', '>=', $location->date_debut)
            ->exists();

        if ($chevauche) {
            return back()->with('erreur', 'La voiture est déjà réservée sur ces dates.');
        }

        $location->update(['statut' => Location::STATUT_VALIDEE, 'motif_refus' => null]);

        return back()->with('succes', 'Demande acceptée.');
    }

    public function refuser(Request $request, Location $location)
    {
        if ($location->statut !== Location::STATUT_EN_ATTENTE) {
            return back()->with('erreur', 'Seule une demande en attente peut être refusée.');
        }

        $donnees = $request->validate([
            'motif_refus' => ['required', 'string', 'max:1000'],
        ], ['motif_refus.required' => 'Vous devez écrire la raison du refus.']);

        $location->update([
            'statut' => Location::STATUT_REFUSEE,
            'motif_refus' => $donnees['motif_refus'],
        ]);

        return back()->with('succes', 'Demande refusée.');
    }

    public function demarrer(Location $location)
    {
        if ($location->statut !== Location::STATUT_VALIDEE) {
            return back()->with('erreur', 'Seule une location validée peut commencer.');
        }

        $location->update(['statut' => Location::STATUT_EN_COURS]);
        $location->vehicule->update(['statut' => Vehicule::STATUT_LOUE]);

        return back()->with('succes', 'Location démarrée. La voiture est maintenant louée.');
    }

    public function terminer(Location $location)
    {
        if ($location->statut !== Location::STATUT_EN_COURS) {
            return back()->with('erreur', 'Seule une location en cours peut se terminer.');
        }

        $location->update(['statut' => Location::STATUT_TERMINEE]);
        $location->vehicule->update(['statut' => Vehicule::STATUT_DISPONIBLE]);

        return back()->with('succes', 'Location terminée. La voiture est de nouveau disponible.');
    }
}
