<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicule;
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicule::query()
            ->where('statut', Vehicule::STATUT_DISPONIBLE)
            ->with('categorie');

        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->input('categorie_id'));
        }

        if ($request->filled('search')) {
            $recherche = $request->input('search');
            $query->where(function ($q) use ($recherche) {
                $q->where('marque', 'like', "%{$recherche}%")
                    ->orWhere('modele', 'like', "%{$recherche}%");
            });
        }

        $vehicules = $query->orderBy('id')->get()->each->append(['photo_url', 'nom_complet']);

        return response()->json($vehicules);
    }

    public function show(string $id)
    {
        $vehicule = Vehicule::with('categorie')->findOrFail($id);
        $vehicule->append(['photo_url', 'nom_complet']);

        return response()->json($vehicule);
    }
}
