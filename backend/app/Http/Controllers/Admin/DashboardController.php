<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Vehicule;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_vehicules' => Vehicule::count(),
            'vehicules_disponibles' => Vehicule::where('statut', Vehicule::STATUT_DISPONIBLE)->count(),
            'demandes_en_attente' => Location::where('statut', Location::STATUT_EN_ATTENTE)->count(),
            'locations_en_cours' => Location::where('statut', Location::STATUT_EN_COURS)->count(),
        ];

        $dernieresDemandes = Location::with(['user', 'vehicule'])
            ->where('statut', Location::STATUT_EN_ATTENTE)
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'dernieresDemandes'));
    }
}
