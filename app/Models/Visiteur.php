<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Visiteur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'prenom', 'email', 'telephone', 'bien_id',
        'agent_id', 'date_visite', 'heure_visite', 'statut', 'notes',
    ];

    protected $casts = [
        'date_visite' => 'date',
    ];

    public function bien(): BelongsTo
    {
        return $this->belongsTo(Bien::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function getNomCompletAttribute(): string
    {
        return trim("{$this->prenom} {$this->nom}");
    }

    public function getStatutCouleurAttribute(): string
    {
        return match ($this->statut) {
            'planifiee' => 'blue',
            'effectuee' => 'emerald',
            'annulee' => 'rose',
            'converti' => 'purple',
            default => 'slate',
        };
    }
}
