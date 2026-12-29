@extends('layouts.admin')

@section('title', $vehicule->exists ? 'Modifier une voiture' : 'Ajouter une voiture')

@section('content')
    <h1>{{ $vehicule->exists ? 'Modifier la voiture' : 'Ajouter une voiture' }}</h1>

    <div class="carte">
        <form action="{{ $vehicule->exists ? route('admin.vehicules.update', $vehicule) : route('admin.vehicules.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($vehicule->exists)
                @method('PUT')
            @endif

            <div class="ligne">
                <div>
                    <label for="marque">Marque</label>
                    <input id="marque" type="text" name="marque" value="{{ old('marque', $vehicule->marque) }}" required>
                    @error('marque') <div class="erreur">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="modele">Modèle</label>
                    <input id="modele" type="text" name="modele" value="{{ old('modele', $vehicule->modele) }}" required>
                    @error('modele') <div class="erreur">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="immatriculation">Immatriculation</label>
                    <input id="immatriculation" type="text" name="immatriculation" value="{{ old('immatriculation', $vehicule->immatriculation) }}" required>
                    @error('immatriculation') <div class="erreur">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="ligne">
                <div>
                    <label for="categorie_id">Catégorie</label>
                    <select id="categorie_id" name="categorie_id" required>
                        <option value="">Choisir...</option>
                        @foreach ($categories as $categorie)
                            <option value="{{ $categorie->id }}" @selected((string) old('categorie_id', $vehicule->categorie_id) === (string) $categorie->id)>{{ $categorie->libelle }}</option>
                        @endforeach
                    </select>
                    @error('categorie_id') <div class="erreur">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="annee">Année</label>
                    <input id="annee" type="number" name="annee" value="{{ old('annee', $vehicule->annee) }}" min="1980" max="{{ date('Y') + 1 }}" required>
                    @error('annee') <div class="erreur">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="nb_places">Nombre de places</label>
                    <input id="nb_places" type="number" name="nb_places" value="{{ old('nb_places', $vehicule->nb_places) }}" min="1" max="50" required>
                    @error('nb_places') <div class="erreur">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="ligne">
                <div>
                    <label for="carburant">Carburant</label>
                    <select id="carburant" name="carburant" required>
                        @foreach ($carburants as $carburant)
                            <option value="{{ $carburant }}" @selected(old('carburant', $vehicule->carburant) === $carburant)>{{ ucfirst($carburant) }}</option>
                        @endforeach
                    </select>
                    @error('carburant') <div class="erreur">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="boite">Boîte de vitesses</label>
                    <select id="boite" name="boite" required>
                        @foreach ($boites as $boite)
                            <option value="{{ $boite }}" @selected(old('boite', $vehicule->boite) === $boite)>{{ ucfirst($boite) }}</option>
                        @endforeach
                    </select>
                    @error('boite') <div class="erreur">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="prix_jour">Prix par jour (FCFA)</label>
                    <input id="prix_jour" type="number" step="0.01" name="prix_jour" value="{{ old('prix_jour', $vehicule->prix_jour) }}" min="0" required>
                    @error('prix_jour') <div class="erreur">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="ligne">
                <div>
                    <label for="statut">Statut</label>
                    <select id="statut" name="statut" required>
                        @foreach ($statuts as $statut)
                            <option value="{{ $statut }}" @selected(old('statut', $vehicule->statut) === $statut)>{{ ucfirst($statut) }}</option>
                        @endforeach
                    </select>
                    @error('statut') <div class="erreur">{{ $message }}</div> @enderror
                </div>
                <div>
                    <label for="photo">Photo</label>
                    <input id="photo" type="file" name="photo" accept="image/*">
                    @if ($vehicule->photo_url)
                        <img src="{{ $vehicule->photo_url }}" alt="Photo actuelle" style="margin-top:8px;width:120px;height:80px;object-fit:cover;border-radius:6px;">
                    @endif
                    @error('photo') <div class="erreur">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="margin-top:20px;display:flex;gap:10px;">
                <button type="submit" class="btn">Enregistrer</button>
                <a class="btn btn-secondaire" href="{{ route('admin.vehicules.index') }}">Annuler</a>
            </div>
        </form>
    </div>
@endsection
