<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contrat extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'bien_id', 'locataire_id', 'agent_id',
        'type', 'date_debut', 'date_fin', 'montant',
        'frequence_paiement', 'caution', 'honoraires',
        'etat', 'conditions', 'document',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'montant' => 'decimal:2',
        'caution' => 'decimal:2',
        'honoraires' => 'decimal:2',
    ];

    public function bien(): BelongsTo
    {
        return $this->belongsTo(Bien::class);
    }

    public function locataire(): BelongsTo
    {
        return $this->belongsTo(Locataire::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }

    public function getMontantPayeAttribute(): float
    {
        return (float) $this->paiements()->where('statut', 'paye')->sum('montant');
    }

    public function getEtatCouleurAttribute(): string
    {
        return match ($this->etat) {
            'actif' => 'emerald',
            'en_attente' => 'amber',
            'resilie' => 'rose',
            'expire' => 'slate',
            default => 'slate',
        };
    }
}
