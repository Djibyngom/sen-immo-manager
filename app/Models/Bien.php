<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bien extends Model
{
    use HasFactory;

    protected $table = 'biens';

    protected $fillable = [
        'reference', 'titre', 'type', 'transaction', 'superficie',
        'nombre_pieces', 'nombre_chambres', 'nombre_sdb',
        'adresse', 'code_postal', 'ville', 'prix', 'statut',
        'description', 'image_principale', 'images', 'equipements', 'proprietaire_id',
    ];

    protected $casts = [
        'images' => 'array',
        'equipements' => 'array',
        'prix' => 'decimal:2',
        'superficie' => 'decimal:2',
    ];

    public function proprietaire(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'proprietaire_id');
    }

    public function contrats(): HasMany
    {
        return $this->hasMany(Contrat::class);
    }

    public function visiteurs(): HasMany
    {
        return $this->hasMany(Visiteur::class);
    }

    public function getStatutCouleurAttribute(): string
    {
        return match ($this->statut) {
            'disponible' => 'emerald',
            'reserve' => 'amber',
            'loue' => 'blue',
            'vendu' => 'purple',
            'en_entretien' => 'rose',
            default => 'slate',
        };
    }
}
