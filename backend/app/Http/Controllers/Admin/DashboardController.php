<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\User;
use App\Models\Vehicule;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_vehicules' => Vehicule::count(),
            'vehicules_disponibles' => Vehicule::where('statut', Vehicule::STATUT_DISPONIBLE)->count(),
            'vehicules_loues' => Vehicule::where('statut', Vehicule::STATUT_LOUE)->count(),
            'demandes_en_attente' => Location::where('statut', Location::STATUT_EN_ATTENTE)->count(),
            'locations_en_cours' => Location::where('statut', Location::STATUT_EN_COURS)->count(),
            'total_clients' => User::where('role', User::ROLE_CLIENT)->count(),
            'total_locations' => Location::count(),
            'revenus' => (float) Location::whereIn('statut', [
                Location::STATUT_VALIDEE,
                Location::STATUT_EN_COURS,
                Location::STATUT_TERMINEE,
            ])->sum('montant_total'),
        ];

        // Taux d'occupation : part des voitures actuellement louees.
        $stats['taux_occupation'] = $stats['total_vehicules'] > 0
            ? (int) round($stats['vehicules_loues'] / $stats['total_vehicules'] * 100)
            : 0;

        $dernieresDemandes = Location::with(['user', 'vehicule'])
            ->where('statut', Location::STATUT_EN_ATTENTE)
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        // Graphique : nombre de demandes par mois sur les 6 derniers mois.
        $debut = Carbon::now()->startOfMonth()->subMonths(5);
        $locationsRecentes = Location::where('date_debut', '>=', $debut->toDateString())
            ->get(['date_debut']);

        $chartMois = ['labels' => [], 'valeurs' => []];
        for ($i = 0; $i < 6; $i++) {
            $mois = $debut->copy()->addMonths($i);
            $cle = $mois->format('Y-m');
            $chartMois['labels'][] = ucfirst($mois->locale('fr')->isoFormat('MMM YY'));
            $chartMois['valeurs'][] = $locationsRecentes
                ->filter(fn (Location $l) => $l->date_debut && $l->date_debut->format('Y-m') === $cle)
                ->count();
        }

        // Graphique : repartition des demandes par statut.
        $repartition = Location::selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $chartStatuts = ['labels' => [], 'valeurs' => []];
        foreach (Location::LIBELLES_STATUTS as $code => $libelle) {
            $chartStatuts['labels'][] = $libelle;
            $chartStatuts['valeurs'][] = (int) ($repartition[$code] ?? 0);
        }

        $derniersClients = User::where('role', User::ROLE_CLIENT)
            ->withCount('locations')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'dernieresDemandes',
            'chartMois',
            'chartStatuts',
            'derniersClients'
        ));
    }
}
