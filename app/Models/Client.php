<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'nom', 'prenom', 'societe', 'email',
        'telephone', 'adresse', 'code_postal', 'ville', 'notes',
    ];

    public function biens(): HasMany
    {
        return $this->hasMany(Bien::class, 'proprietaire_id');
    }

    public function getNomCompletAttribute(): string
    {
        if ($this->type === 'professionnel' && $this->societe) {
            return $this->societe;
        }
        return trim("{$this->prenom} {$this->nom}");
    }
}
