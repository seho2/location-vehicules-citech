<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Vehicule extends Model
{
    use HasFactory;

    public const STATUT_DISPONIBLE = 'disponible';

    public const STATUT_LOUE = 'loue';

    public const STATUT_MAINTENANCE = 'maintenance';

    public const STATUTS = [
        self::STATUT_DISPONIBLE,
        self::STATUT_LOUE,
        self::STATUT_MAINTENANCE,
    ];

    public const CARBURANTS = ['essence', 'diesel', 'hybride', 'electrique'];

    public const BOITES = ['manuelle', 'automatique'];

    protected $fillable = [
        'categorie_id',
        'marque',
        'modele',
        'immatriculation',
        'annee',
        'carburant',
        'boite',
        'nb_places',
        'prix_jour',
        'photo',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'annee' => 'integer',
            'nb_places' => 'integer',
            'prix_jour' => 'decimal:2',
        ];
    }

    /**
     * La catégorie de la voiture.
     */
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    /**
     * Une voiture a plusieurs locations.
     */
    public function locations(): HasMany
    {
        return $this->hasMany(Location::class);
    }

    /**
     * Adresse complète de la photo (null si aucune photo).
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if (blank($this->photo)) {
            return null;
        }

        return Storage::disk('public')->url($this->photo);
    }

    public function getNomCompletAttribute(): string
    {
        return $this->marque.' '.$this->modele;
    }
}
