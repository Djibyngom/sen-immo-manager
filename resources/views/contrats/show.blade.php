@extends('layouts.app')
@section('title', 'Contrat '.$contrat->reference)
@section('subtitle', ucfirst($contrat->type).' · '.$contrat->etat)
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 space-y-4">
        <div class="glass-card rounded-2xl p-6">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider">Référence</p>
                    <h2 class="text-2xl font-bold text-slate-800 font-mono">{{ $contrat->reference }}</h2>
                </div>
                <span class="text-sm uppercase font-bold px-3 py-1.5 rounded-full bg-{{ $contrat->etat_couleur }}-100 text-{{ $contrat->etat_couleur }}-700">{{ $contrat->etat }}</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-5">
                <div class="p-4 rounded-xl bg-white/60">
                    <p class="text-xs text-slate-500">Date de début</p>
                    <p class="font-bold">{{ $contrat->date_debut->format('d M Y') }}</p>
                </div>
                <div class="p-4 rounded-xl bg-white/60">
                    <p class="text-xs text-slate-500">Date de fin</p>
                    <p class="font-bold">{{ $contrat->date_fin?->format('d M Y') ?? '—' }}</p>
                </div>
                <div class="p-4 rounded-xl bg-emerald-50">
                    <p class="text-xs text-emerald-700">Montant</p>
                    <p class="font-bold text-emerald-800">{{ number_format($contrat->montant, 2, ',', ' ') }} € <span class="text-xs font-normal">/ {{ $contrat->frequence_paiement }}</span></p>
                </div>
                <div class="p-4 rounded-xl bg-white/60">
                    <p class="text-xs text-slate-500">Caution</p>
                    <p class="font-bold">{{ $contrat->caution ? number_format($contrat->caution, 0, ',', ' ').' €' : '—' }}</p>
                </div>
            </div>

            @if($contrat->conditions)
                <div>
                    <h3 class="font-bold text-slate-800 mb-2">Conditions particulières</h3>
                    <p class="text-sm text-slate-600 whitespace-pre-line p-4 rounded-xl bg-white/60">{{ $contrat->conditions }}</p>
                </div>
            @endif
        </div>

        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-slate-800">Paiements</h3>
                <a href="{{ route('paiements.create') }}" class="text-sm text-indigo-600 font-semibold">+ Ajouter</a>
            </div>
            <div class="space-y-2">
                @forelse($contrat->paiements as $p)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-white/60">
                        <div>
                            <p class="font-semibold">{{ $p->date_paiement->format('d/m/Y') }} · {{ number_format($p->montant, 0, ',', ' ') }} €</p>
                            <p class="text-xs text-slate-500">{{ ucfirst($p->methode) }} · {{ $p->reference }}</p>
                        </div>
                        <span class="text-[10px] uppercase font-bold px-2 py-1 rounded-full bg-{{ $p->statut_couleur }}-100 text-{{ $p->statut_couleur }}-700">{{ $p->statut }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">Aucun paiement enregistré</p>
                @endforelse
            </div>
            @if($contrat->paiements->count())
                <div class="mt-3 pt-3 border-t border-white/40 flex items-center justify-between">
                    <span class="text-sm font-semibold text-slate-600">Total encaissé</span>
                    <span class="font-bold text-lg text-emerald-700">{{ number_format($contrat->montant_paye, 0, ',', ' ') }} €</span>
                </div>
            @endif
        </div>
    </div>

    <div class="space-y-4">
        <div class="glass-card rounded-2xl p-5">
            <h3 class="font-bold text-slate-800 mb-3">Bien concerné</h3>
            @if($contrat->bien)
                <a href="{{ route('biens.show', $contrat->bien) }}" class="block p-3 rounded-xl bg-white/60 hover:bg-white">
                    <p class="font-semibold">{{ $contrat->bien->titre }}</p>
                    <p class="text-xs text-slate-500">{{ $contrat->bien->ville }}</p>
                </a>
            @endif
        </div>
        <div class="glass-card rounded-2xl p-5">
            <h3 class="font-bold text-slate-800 mb-3">Locataire</h3>
            @if($contrat->locataire)
                <a href="{{ route('locataires.show', $contrat->locataire) }}" class="block p-3 rounded-xl bg-white/60 hover:bg-white">
                    <p class="font-semibold">{{ $contrat->locataire->nom_complet }}</p>
                    <p class="text-xs text-slate-500">{{ $contrat->locataire->telephone }}</p>
                </a>
            @endif
        </div>
        <div class="space-y-2">
            <a href="{{ route('contrats.edit', $contrat) }}" class="block text-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-400 to-orange-500 text-white font-semibold"><i class="bi bi-pencil"></i> Modifier</a>
            <form method="POST" action="{{ route('contrats.destroy', $contrat) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')
                <button class="w-full px-4 py-2.5 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 font-semibold"><i class="bi bi-trash"></i> Supprimer</button>
            </form>
        </div>
    </div>
</div>
@endsection
