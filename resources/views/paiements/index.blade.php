@extends('layouts.app')
@section('title', 'Paiements')
@section('subtitle', $paiements->total().' paiement(s)')
@section('content')
<div class="flex flex-col sm:flex-row gap-3 mb-5">
    <form method="GET" class="flex-1 flex flex-wrap gap-2">
        <div class="flex-1 min-w-[200px] relative">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Référence, locataire…" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
        </div>
        <select name="statut" class="px-3 py-2.5 rounded-xl bg-white/70 border border-white/80 outline-none">
            <option value="">Tous statuts</option>
            @foreach(['paye','en_attente','en_retard','annule'] as $s)
                <option value="{{ $s }}" @selected(request('statut')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
            @endforeach
        </select>
        <button class="px-4 py-2.5 rounded-xl bg-slate-800 text-white font-semibold"><i class="bi bi-funnel"></i></button>
    </form>
    <a href="{{ route('paiements.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition"><i class="bi bi-plus-lg"></i> Nouveau paiement</a>
</div>

<div class="glass-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto scrollbar-thin">
        <table class="w-full text-sm">
            <thead class="bg-white/40 text-xs uppercase tracking-wider text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Référence</th>
                    <th class="px-4 py-3 text-left">Date</th>
                    <th class="px-4 py-3 text-left">Contrat</th>
                    <th class="px-4 py-3 text-left">Méthode</th>
                    <th class="px-4 py-3 text-right">Montant</th>
                    <th class="px-4 py-3 text-center">Statut</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/40">
                @forelse($paiements as $p)
                    <tr class="hover:bg-white/40 transition">
                        <td class="px-4 py-3 font-mono text-xs">{{ $p->reference }}</td>
                        <td class="px-4 py-3">{{ $p->date_paiement->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <p class="text-xs font-mono">{{ $p->contrat?->reference }}</p>
                            <p class="text-xs text-slate-500">{{ $p->contrat?->locataire?->nom_complet }}</p>
                        </td>
                        <td class="px-4 py-3 capitalize">{{ str_replace('_',' ', $p->methode) }}</td>
                        <td class="px-4 py-3 text-right font-bold">{{ number_format($p->montant, 0, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-[10px] uppercase font-bold px-2 py-1 rounded-full bg-{{ $p->statut_couleur }}-100 text-{{ $p->statut_couleur }}-700">{{ str_replace('_',' ',$p->statut) }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-1">
                                <a href="{{ route('paiements.show', $p) }}" class="w-8 h-8 rounded-lg bg-white/70 hover:bg-indigo-100 text-indigo-600 inline-flex items-center justify-center"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('paiements.edit', $p) }}" class="w-8 h-8 rounded-lg bg-white/70 hover:bg-amber-100 text-amber-600 inline-flex items-center justify-center"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('paiements.destroy', $p) }}" onsubmit="return confirm('Supprimer ?')" class="inline">@csrf @method('DELETE')
                                    <button class="w-8 h-8 rounded-lg bg-white/70 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-12 text-center text-slate-400"><i class="bi bi-cash-stack text-4xl"></i><p class="mt-2">Aucun paiement</p></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-6">{{ $paiements->links() }}</div>
@endsection
