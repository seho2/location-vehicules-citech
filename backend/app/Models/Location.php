<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Location extends Model
{
    use HasFactory;

    public const STATUT_EN_ATTENTE = 'en_attente';

    public const STATUT_VALIDEE = 'validee';

    public const STATUT_REFUSEE = 'refusee';

    public const STATUT_EN_COURS = 'en_cours';

    public const STATUT_TERMINEE = 'terminee';

    public const STATUT_ANNULEE = 'annulee';

    public const STATUTS = [
        self::STATUT_EN_ATTENTE,
        self::STATUT_VALIDEE,
        self::STATUT_REFUSEE,
        self::STATUT_EN_COURS,
        self::STATUT_TERMINEE,
        self::STATUT_ANNULEE,
    ];

    /**
     * Statuts qui bloquent la voiture sur une période (règle 4).
     */
    public const STATUTS_RESERVANTS = [
        self::STATUT_VALIDEE,
        self::STATUT_EN_COURS,
    ];

    public const LIBELLES_STATUTS = [
        self::STATUT_EN_ATTENTE => 'En attente',
        self::STATUT_VALIDEE => 'Validée',
        self::STATUT_REFUSEE => 'Refusée',
        self::STATUT_EN_COURS => 'En cours',
        self::STATUT_TERMINEE => 'Terminée',
        self::STATUT_ANNULEE => 'Annulée',
    ];

    protected $fillable = [
        'user_id',
        'vehicule_id',
        'date_debut',
        'date_fin',
        'lieu_prise_en_charge',
        'nb_jours',
        'montant_total',
        'statut',
        'motif_refus',
        'commentaire',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'nb_jours' => 'integer',
            'montant_total' => 'decimal:2',
        ];
    }

    /**
     * Le client qui a fait la demande.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * La voiture demandée.
     */
    public function vehicule(): BelongsTo
    {
        return $this->belongsTo(Vehicule::class);
    }

    /**
     * Règle 3 : nombre de jours = (date_fin - date_debut) + 1.
     */
    public static function calculerNbJours(string $dateDebut, string $dateFin): int
    {
        $debut = Carbon::parse($dateDebut)->startOfDay();
        $fin = Carbon::parse($dateFin)->startOfDay();

        return (int) $debut->diffInDays($fin) + 1;
    }

    /**
     * Règle 3 : prix total = nombre de jours × prix par jour.
     */
    public static function calculerMontantTotal(int $nbJours, float|string $prixJour): float
    {
        return round($nbJours * (float) $prixJour, 2);
    }

    public function getLibelleStatutAttribute(): string
    {
        return self::LIBELLES_STATUTS[$this->statut] ?? $this->statut;
    }

    /**
     * Une location peut être annulée par le client uniquement si elle est en attente (règle 6).
     */
    public function estAnnulable(): bool
    {
        return $this->statut === self::STATUT_EN_ATTENTE;
    }
}
