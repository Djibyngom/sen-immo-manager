@extends('layouts.app')
@section('title', 'Paiement '.$paiement->reference)
@section('content')
<div class="max-w-2xl">
    <div class="glass-card rounded-2xl p-6">
        <div class="flex flex-wrap items-start justify-between gap-3 mb-5">
            <div>
                <p class="text-xs text-slate-500 uppercase tracking-wider">Référence</p>
                <h2 class="text-2xl font-bold text-slate-800 font-mono">{{ $paiement->reference }}</h2>
            </div>
            <span class="text-sm uppercase font-bold px-3 py-1.5 rounded-full bg-{{ $paiement->statut_couleur }}-100 text-{{ $paiement->statut_couleur }}-700">{{ str_replace('_',' ',$paiement->statut) }}</span>
        </div>

        <div class="text-center p-6 rounded-2xl bg-gradient-to-br from-emerald-500/90 to-teal-500/90 text-white mb-5">
            <p class="text-xs uppercase tracking-wider opacity-80">Montant</p>
            <p class="text-4xl font-bold">{{ number_format($paiement->montant, 2, ',', ' ') }} €</p>
        </div>

        <div class="grid grid-cols-2 gap-3 text-sm">
            <div class="p-3 rounded-xl bg-white/60"><p class="text-xs text-slate-500">Date</p><p class="font-semibold">{{ $paiement->date_paiement->format('d/m/Y') }}</p></div>
            <div class="p-3 rounded-xl bg-white/60"><p class="text-xs text-slate-500">Méthode</p><p class="font-semibold capitalize">{{ str_replace('_',' ', $paiement->methode) }}</p></div>
            @if($paiement->periode)<div class="p-3 rounded-xl bg-white/60"><p class="text-xs text-slate-500">Période</p><p class="font-semibold">{{ $paiement->periode }}</p></div>@endif
            @if($paiement->date_echeance)<div class="p-3 rounded-xl bg-white/60"><p class="text-xs text-slate-500">Échéance</p><p class="font-semibold">{{ $paiement->date_echeance->format('d/m/Y') }}</p></div>@endif
        </div>

        @if($paiement->contrat)
            <div class="mt-5 p-4 rounded-xl bg-white/60">
                <p class="text-xs text-slate-500 mb-1">Contrat associé</p>
                <a href="{{ route('contrats.show', $paiement->contrat) }}" class="font-semibold text-indigo-600 hover:underline">{{ $paiement->contrat->reference }}</a>
                <p class="text-xs text-slate-500">{{ $paiement->contrat->locataire?->nom_complet }}</p>
            </div>
        @endif

        @if($paiement->notes)
            <div class="mt-4 p-4 rounded-xl bg-amber-50"><p class="text-xs text-amber-700">Notes</p><p class="text-sm">{{ $paiement->notes }}</p></div>
        @endif

        <div class="flex gap-2 mt-6">
            <a href="{{ route('paiements.edit', $paiement) }}" class="flex-1 text-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-400 to-orange-500 text-white font-semibold"><i class="bi bi-pencil"></i> Modifier</a>
            <form method="POST" action="{{ route('paiements.destroy', $paiement) }}" onsubmit="return confirm('Supprimer ?')" class="flex-1">@csrf @method('DELETE')
                <button class="w-full px-4 py-2.5 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 font-semibold"><i class="bi bi-trash"></i> Supprimer</button>
            </form>
        </div>
    </div>
</div>
@endsection
