<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Vehicule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehiculeController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicule::with('categorie')->orderByDesc('id');

        if ($request->filled('search')) {
            $recherche = $request->input('search');
            $query->where(function ($q) use ($recherche) {
                $q->where('marque', 'like', "%{$recherche}%")
                    ->orWhere('modele', 'like', "%{$recherche}%")
                    ->orWhere('immatriculation', 'like', "%{$recherche}%");
            });
        }

        if ($request->filled('categorie_id')) {
            $query->where('categorie_id', $request->input('categorie_id'));
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->input('statut'));
        }

        $vehicules = $query->get();
        $categories = Categorie::orderBy('libelle')->get();

        return view('admin.vehicules.index', compact('vehicules', 'categories'));
    }

    public function create()
    {
        return view('admin.vehicules.form', [
            'vehicule' => new Vehicule(['statut' => Vehicule::STATUT_DISPONIBLE]),
            'categories' => Categorie::orderBy('libelle')->get(),
            'carburants' => Vehicule::CARBURANTS,
            'boites' => Vehicule::BOITES,
            'statuts' => Vehicule::STATUTS,
        ]);
    }

    public function store(Request $request)
    {
        $donnees = $this->valider($request);
        $donnees['photo'] = $this->enregistrerPhoto($request);

        Vehicule::create($donnees);

        return redirect()->route('admin.vehicules.index')->with('succes', 'Voiture ajoutée.');
    }

    public function show(Vehicule $vehicule)
    {
        $vehicule->load('categorie', 'locations.user');

        return view('admin.vehicules.show', compact('vehicule'));
    }

    public function edit(Vehicule $vehicule)
    {
        return view('admin.vehicules.form', [
            'vehicule' => $vehicule,
            'categories' => Categorie::orderBy('libelle')->get(),
            'carburants' => Vehicule::CARBURANTS,
            'boites' => Vehicule::BOITES,
            'statuts' => Vehicule::STATUTS,
        ]);
    }

    public function update(Request $request, Vehicule $vehicule)
    {
        $donnees = $this->valider($request, $vehicule->id);

        if ($request->hasFile('photo')) {
            if ($vehicule->photo) {
                Storage::disk('public')->delete($vehicule->photo);
            }
            $donnees['photo'] = $this->enregistrerPhoto($request);
        }

        $vehicule->update($donnees);

        return redirect()->route('admin.vehicules.index')->with('succes', 'Voiture modifiée.');
    }

    public function destroy(Vehicule $vehicule)
    {
        if ($vehicule->photo) {
            Storage::disk('public')->delete($vehicule->photo);
        }

        $vehicule->delete();

        return redirect()->route('admin.vehicules.index')->with('succes', 'Voiture supprimée.');
    }

    private function valider(Request $request, ?int $ignorerId = null): array
    {
        return $request->validate([
            'categorie_id' => ['required', 'exists:categories,id'],
            'marque' => ['required', 'string', 'max:255'],
            'modele' => ['required', 'string', 'max:255'],
            'immatriculation' => ['required', 'string', 'max:255', 'unique:vehicules,immatriculation'.($ignorerId ? ','.$ignorerId : '')],
            'annee' => ['required', 'integer', 'min:1980', 'max:'.(date('Y') + 1)],
            'carburant' => ['required', 'in:'.implode(',', Vehicule::CARBURANTS)],
            'boite' => ['required', 'in:'.implode(',', Vehicule::BOITES)],
            'nb_places' => ['required', 'integer', 'min:1', 'max:50'],
            'prix_jour' => ['required', 'numeric', 'min:0'],
            'statut' => ['required', 'in:'.implode(',', Vehicule::STATUTS)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }

    private function enregistrerPhoto(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        return $request->file('photo')->store('vehicules', 'public');
    }
}
