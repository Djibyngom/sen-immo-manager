@extends('layouts.app')
@section('title', 'Biens immobiliers')
@section('subtitle', $biens->total().' bien(s) au total')

@section('content')
<div class="flex flex-col sm:flex-row gap-3 mb-5">
    <form method="GET" class="flex-1 flex flex-wrap gap-2">
        <div class="flex-1 min-w-[200px] relative">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher titre, référence, ville…"
                   class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 outline-none">
        </div>
        <select name="type" class="px-3 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            <option value="">Tous types</option>
            @foreach(['appartement','maison','villa','bureau','local','terrain'] as $t)
                <option value="{{ $t }}" @selected(request('type')===$t)>{{ ucfirst($t) }}</option>
            @endforeach
        </select>
        <select name="statut" class="px-3 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
            <option value="">Tous statuts</option>
            @foreach(['disponible','reserve','loue','vendu','en_entretien'] as $s)
                <option value="{{ $s }}" @selected(request('statut')===$s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
            @endforeach
        </select>
        <button class="px-4 py-2.5 rounded-xl bg-slate-800 text-white font-semibold hover:bg-slate-900"><i class="bi bi-funnel"></i> Filtrer</button>
    </form>
    <a href="{{ route('biens.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition">
        <i class="bi bi-plus-lg"></i> Nouveau bien
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
    @forelse($biens as $bien)
        <div class="glass-card rounded-2xl overflow-hidden hover:-translate-y-1 hover:shadow-2xl transition-all duration-300 group">
            <div class="relative h-44 bg-gradient-to-br from-indigo-200 to-purple-200 overflow-hidden">
                @if($bien->image_principale)
                    <img src="{{ asset('storage/'.$bien->image_principale) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="">
                @else
                    <div class="w-full h-full flex items-center justify-center"><i class="bi bi-house text-6xl text-white/60"></i></div>
                @endif
                <span class="absolute top-3 right-3 text-[10px] uppercase font-bold px-2 py-1 rounded-full bg-{{ $bien->statut_couleur }}-100 text-{{ $bien->statut_couleur }}-700 shadow">{{ str_replace('_',' ',$bien->statut) }}</span>
                <span class="absolute top-3 left-3 text-[10px] uppercase font-bold px-2 py-1 rounded-full bg-white/80 text-slate-700 shadow">{{ $bien->transaction }}</span>
            </div>
            <div class="p-4">
                <p class="text-[11px] text-slate-400 font-mono">{{ $bien->reference }}</p>
                <h3 class="font-bold text-slate-800 truncate">{{ $bien->titre }}</h3>
                <p class="text-xs text-slate-500 mb-3"><i class="bi bi-geo-alt"></i> {{ $bien->ville }}</p>
                <div class="flex gap-3 text-xs text-slate-600 mb-3">
                    <span><i class="bi bi-rulers"></i> {{ $bien->superficie }} m²</span>
                    @if($bien->nombre_pieces)<span><i class="bi bi-door-open"></i> {{ $bien->nombre_pieces }} p.</span>@endif
                    @if($bien->nombre_chambres)<span><i class="bi bi-moon-stars"></i> {{ $bien->nombre_chambres }} ch.</span>@endif
                </div>
                <div class="flex items-center justify-between">
                    <p class="font-bold text-lg bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">{{ number_format($bien->prix, 0, ',', ' ') }} €</p>
                    <div class="flex gap-1">
                        <a href="{{ route('biens.show', $bien) }}" class="w-8 h-8 rounded-lg bg-white/70 hover:bg-indigo-100 text-indigo-600 flex items-center justify-center" title="Voir"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('biens.edit', $bien) }}" class="w-8 h-8 rounded-lg bg-white/70 hover:bg-amber-100 text-amber-600 flex items-center justify-center" title="Modifier"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('biens.destroy', $bien) }}" onsubmit="return confirm('Supprimer ce bien ?')">@csrf @method('DELETE')
                            <button class="w-8 h-8 rounded-lg bg-white/70 hover:bg-rose-100 text-rose-600 flex items-center justify-center" title="Supprimer"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full glass-card rounded-2xl py-16 text-center">
            <i class="bi bi-house-x text-6xl text-slate-300"></i>
            <p class="mt-4 text-slate-500">Aucun bien ne correspond à votre recherche.</p>
        </div>
    @endforelse
</div>

<div class="mt-6">{{ $biens->links() }}</div>
@endsection
