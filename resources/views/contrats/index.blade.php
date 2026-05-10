@extends('layouts.app')
@section('title', 'Contrats')
@section('subtitle', $contrats->total().' contrat(s)')
@section('content')
<div class="flex flex-col sm:flex-row gap-3 mb-5">
    <form method="GET" class="flex-1 flex flex-wrap gap-2">
        <div class="flex-1 min-w-[200px] relative">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Référence, locataire, bien…" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
        </div>
        <select name="etat" class="px-3 py-2.5 rounded-xl bg-white/70 border border-white/80 outline-none">
            <option value="">Tous états</option>
            @foreach(['actif','resilie','expire','en_attente'] as $e)
                <option value="{{ $e }}" @selected(request('etat')===$e)>{{ ucfirst($e) }}</option>
            @endforeach
        </select>
        <select name="type" class="px-3 py-2.5 rounded-xl bg-white/70 border border-white/80 outline-none">
            <option value="">Tous types</option>
            <option value="location" @selected(request('type')==='location')>Location</option>
            <option value="vente" @selected(request('type')==='vente')>Vente</option>
        </select>
        <button class="px-4 py-2.5 rounded-xl bg-slate-800 text-white font-semibold"><i class="bi bi-funnel"></i></button>
    </form>
    <a href="{{ route('contrats.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition"><i class="bi bi-plus-lg"></i> Nouveau contrat</a>
</div>

<div class="glass-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto scrollbar-thin">
        <table class="w-full text-sm">
            <thead class="bg-white/40 text-xs uppercase tracking-wider text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Référence</th>
                    <th class="px-4 py-3 text-left">Bien</th>
                    <th class="px-4 py-3 text-left">Locataire</th>
                    <th class="px-4 py-3 text-left">Période</th>
                    <th class="px-4 py-3 text-right">Montant</th>
                    <th class="px-4 py-3 text-center">État</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/40">
                @forelse($contrats as $c)
                    <tr class="hover:bg-white/40 transition">
                        <td class="px-4 py-3 font-mono text-xs">{{ $c->reference }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-800 truncate max-w-[180px]">{{ $c->bien?->titre ?? '—' }}</p>
                            <p class="text-xs text-slate-500">{{ $c->bien?->ville }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $c->locataire?->nom_complet ?? '—' }}</td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $c->date_debut->format('d/m/Y') }}<br>
                            <span class="text-slate-400">→ {{ $c->date_fin?->format('d/m/Y') ?? '∞' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right font-bold">{{ number_format($c->montant, 0, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-[10px] uppercase font-bold px-2 py-1 rounded-full bg-{{ $c->etat_couleur }}-100 text-{{ $c->etat_couleur }}-700">{{ $c->etat }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-1">
                                <a href="{{ route('contrats.show', $c) }}" class="w-8 h-8 rounded-lg bg-white/70 hover:bg-indigo-100 text-indigo-600 inline-flex items-center justify-center"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('contrats.edit', $c) }}" class="w-8 h-8 rounded-lg bg-white/70 hover:bg-amber-100 text-amber-600 inline-flex items-center justify-center"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('contrats.destroy', $c) }}" onsubmit="return confirm('Supprimer ?')" class="inline">@csrf @method('DELETE')
                                    <button class="w-8 h-8 rounded-lg bg-white/70 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-12 text-center text-slate-400"><i class="bi bi-file-earmark-x text-4xl"></i><p class="mt-2">Aucun contrat</p></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-6">{{ $contrats->links() }}</div>
@endsection
