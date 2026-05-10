@extends('layouts.app')
@section('title', 'Visites')
@section('subtitle', $visiteurs->total().' visite(s)')
@section('content')
<div class="flex flex-col sm:flex-row gap-3 mb-5">
    <form method="GET" class="flex-1 flex flex-wrap gap-2">
        <div class="flex-1 min-w-[200px] relative">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher…" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
        </div>
        <select name="statut" class="px-3 py-2.5 rounded-xl bg-white/70 border border-white/80 outline-none">
            <option value="">Tous statuts</option>
            @foreach(['planifiee','effectuee','annulee','converti'] as $s)
                <option value="{{ $s }}" @selected(request('statut')===$s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="px-4 py-2.5 rounded-xl bg-slate-800 text-white font-semibold"><i class="bi bi-funnel"></i></button>
    </form>
    <a href="{{ route('visiteurs.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition"><i class="bi bi-plus-lg"></i> Planifier visite</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @forelse($visiteurs as $v)
        <div class="glass-card rounded-2xl p-5 hover:-translate-y-1 transition">
            <div class="flex items-start gap-3 mb-3">
                <div class="flex flex-col items-center justify-center w-14 h-14 rounded-xl bg-gradient-to-br from-blue-400 to-indigo-500 text-white">
                    <span class="text-[10px] uppercase font-bold">{{ $v->date_visite->translatedFormat('M') }}</span>
                    <span class="text-xl font-bold leading-none">{{ $v->date_visite->format('d') }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-slate-800 truncate">{{ $v->nom_complet }}</p>
                    <p class="text-xs text-slate-500"><i class="bi bi-clock"></i> {{ substr($v->heure_visite, 0, 5) }} · {{ $v->telephone }}</p>
                </div>
                <span class="text-[10px] uppercase font-bold px-2 py-1 rounded-full bg-{{ $v->statut_couleur }}-100 text-{{ $v->statut_couleur }}-700">{{ $v->statut }}</span>
            </div>
            <a href="{{ route('biens.show', $v->bien) }}" class="block p-3 rounded-xl bg-white/60 hover:bg-white mb-3">
                <p class="text-xs text-slate-500">Bien</p>
                <p class="font-semibold text-sm truncate">{{ $v->bien?->titre }}</p>
            </a>
            <div class="flex gap-1 justify-end">
                <a href="{{ route('visiteurs.show', $v) }}" class="w-8 h-8 rounded-lg bg-white/70 hover:bg-indigo-100 text-indigo-600 inline-flex items-center justify-center"><i class="bi bi-eye"></i></a>
                <a href="{{ route('visiteurs.edit', $v) }}" class="w-8 h-8 rounded-lg bg-white/70 hover:bg-amber-100 text-amber-600 inline-flex items-center justify-center"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('visiteurs.destroy', $v) }}" onsubmit="return confirm('Supprimer ?')" class="inline">@csrf @method('DELETE')
                    <button class="w-8 h-8 rounded-lg bg-white/70 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-full glass-card rounded-2xl py-16 text-center">
            <i class="bi bi-calendar-x text-6xl text-slate-300"></i>
            <p class="mt-4 text-slate-500">Aucune visite planifiée</p>
        </div>
    @endforelse
</div>
<div class="mt-6">{{ $visiteurs->links() }}</div>
@endsection
