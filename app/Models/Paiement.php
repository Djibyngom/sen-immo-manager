<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'contrat_id', 'montant', 'date_paiement',
        'date_echeance', 'methode', 'statut', 'periode', 'notes',
    ];

    protected $casts = [
        'date_paiement' => 'date',
        'date_echeance' => 'date',
        'montant' => 'decimal:2',
    ];

    public function contrat(): BelongsTo
    {
        return $this->belongsTo(Contrat::class);
    }

    public function getStatutCouleurAttribute(): string
    {
        return match ($this->statut) {
            'paye' => 'emerald',
            'en_attente' => 'amber',
            'en_retard' => 'rose',
            'annule' => 'slate',
            default => 'slate',
        };
    }
}
