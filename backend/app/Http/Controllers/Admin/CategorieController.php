<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::withCount('vehicules')->orderBy('libelle')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.form', ['categorie' => new Categorie]);
    }

    public function store(Request $request)
    {
        $donnees = $this->valider($request);

        Categorie::create($donnees);

        return redirect()->route('admin.categories.index')->with('succes', 'Catégorie ajoutée.');
    }

    public function edit(Categorie $categorie)
    {
        return view('admin.categories.form', compact('categorie'));
    }

    public function update(Request $request, Categorie $categorie)
    {
        $donnees = $this->valider($request, $categorie->id);

        $categorie->update($donnees);

        return redirect()->route('admin.categories.index')->with('succes', 'Catégorie modifiée.');
    }

    public function destroy(Categorie $categorie)
    {
        if ($categorie->vehicules()->exists()) {
            return back()->with('erreur', 'Impossible de supprimer : cette catégorie contient des voitures.');
        }

        $categorie->delete();

        return redirect()->route('admin.categories.index')->with('succes', 'Catégorie supprimée.');
    }

    private function valider(Request $request, ?int $ignorerId = null): array
    {
        return $request->validate([
            'libelle' => ['required', 'string', 'max:255', 'unique:categories,libelle'.($ignorerId ? ','.$ignorerId : '')],
            'description' => ['nullable', 'string'],
        ]);
    }
}
