@extends('layouts.app')
@section('title', $locataire->nom_complet)
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 space-y-4">
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-rose-400 to-orange-500 text-white flex items-center justify-center font-bold text-xl">
                    {{ strtoupper(mb_substr($locataire->prenom, 0, 1).mb_substr($locataire->nom, 0, 1)) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">{{ $locataire->nom_complet }}</h2>
                    @if($locataire->profession)<p class="text-slate-500">{{ $locataire->profession }}</p>@endif
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                <div class="p-3 rounded-xl bg-white/60"><i class="bi bi-telephone text-rose-500"></i> {{ $locataire->telephone }}</div>
                @if($locataire->email)<div class="p-3 rounded-xl bg-white/60"><i class="bi bi-envelope text-rose-500"></i> {{ $locataire->email }}</div>@endif
                @if($locataire->ville)<div class="p-3 rounded-xl bg-white/60"><i class="bi bi-geo-alt text-rose-500"></i> {{ $locataire->ville }}</div>@endif
                @if($locataire->revenu_mensuel)<div class="p-3 rounded-xl bg-emerald-50"><i class="bi bi-currency-euro text-emerald-600"></i> Revenu : {{ number_format($locataire->revenu_mensuel, 0, ',', ' ') }} €/mois</div>@endif
                @if($locataire->garant_nom)<div class="p-3 rounded-xl bg-white/60 md:col-span-2"><i class="bi bi-shield-check text-indigo-500"></i> Garant : {{ $locataire->garant_nom }} ({{ $locataire->garant_telephone }})</div>@endif
                @if($locataire->notes)<div class="p-3 rounded-xl bg-amber-50 md:col-span-2"><strong>Notes :</strong> {{ $locataire->notes }}</div>@endif
            </div>
        </div>

        <div class="glass-card rounded-2xl p-6">
            <h3 class="font-bold text-slate-800 mb-3">Contrats ({{ $locataire->contrats->count() }})</h3>
            <div class="space-y-2">
                @forelse($locataire->contrats as $ct)
                    <a href="{{ route('contrats.show', $ct) }}" class="flex items-center justify-between p-3 rounded-xl bg-white/60 hover:bg-white">
                        <div>
                            <p class="font-semibold">{{ $ct->reference }} · {{ $ct->bien?->titre }}</p>
                            <p class="text-xs text-slate-500">{{ $ct->date_debut->format('d/m/Y') }} — {{ $ct->date_fin?->format('d/m/Y') ?? '∞' }}</p>
                        </div>
                        <span class="text-[10px] uppercase font-bold px-2 py-1 rounded-full bg-{{ $ct->etat_couleur }}-100 text-{{ $ct->etat_couleur }}-700">{{ $ct->etat }}</span>
                    </a>
                @empty
                    <p class="text-sm text-slate-400">Aucun contrat</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-3">
        <a href="{{ route('locataires.edit', $locataire) }}" class="block text-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-400 to-orange-500 text-white font-semibold"><i class="bi bi-pencil"></i> Modifier</a>
        <form method="POST" action="{{ route('locataires.destroy', $locataire) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')
            <button class="w-full px-4 py-2.5 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 font-semibold"><i class="bi bi-trash"></i> Supprimer</button>
        </form>
    </div>
</div>
@endsection
