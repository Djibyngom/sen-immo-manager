<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Locataire extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'prenom', 'email', 'telephone', 'adresse',
        'code_postal', 'ville', 'date_naissance', 'profession',
        'revenu_mensuel', 'garant_nom', 'garant_telephone',
        'piece_identite', 'notes',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'revenu_mensuel' => 'decimal:2',
    ];

    public function contrats(): HasMany
    {
        return $this->hasMany(Contrat::class);
    }

    public function getNomCompletAttribute(): string
    {
        return trim("{$this->prenom} {$this->nom}");
    }
}
