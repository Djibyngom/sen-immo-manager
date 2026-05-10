@extends('layouts.app')
@section('title', $bien->titre)
@section('subtitle', 'Référence : '.$bien->reference)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 space-y-4">
        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="h-72 bg-gradient-to-br from-indigo-200 to-purple-200 relative">
                @if($bien->image_principale)
                    <img src="{{ asset('storage/'.$bien->image_principale) }}" class="w-full h-full object-cover" alt="">
                @else
                    <div class="w-full h-full flex items-center justify-center"><i class="bi bi-house text-8xl text-white/60"></i></div>
                @endif
                <span class="absolute top-4 right-4 text-xs uppercase font-bold px-3 py-1.5 rounded-full bg-{{ $bien->statut_couleur }}-100 text-{{ $bien->statut_couleur }}-700 shadow">{{ str_replace('_',' ',$bien->statut) }}</span>
            </div>
            <div class="p-6">
                <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800">{{ $bien->titre }}</h2>
                        <p class="text-slate-500"><i class="bi bi-geo-alt"></i> {{ $bien->adresse }}, {{ $bien->code_postal }} {{ $bien->ville }}</p>
                    </div>
                    <p class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">{{ number_format($bien->prix, 0, ',', ' ') }} €</p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
                    <div class="p-3 rounded-xl bg-white/60 text-center">
                        <p class="text-xs text-slate-500">Type</p>
                        <p class="font-bold capitalize">{{ $bien->type }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-white/60 text-center">
                        <p class="text-xs text-slate-500">Superficie</p>
                        <p class="font-bold">{{ $bien->superficie }} m²</p>
                    </div>
                    <div class="p-3 rounded-xl bg-white/60 text-center">
                        <p class="text-xs text-slate-500">Pièces</p>
                        <p class="font-bold">{{ $bien->nombre_pieces ?? '—' }}</p>
                    </div>
                    <div class="p-3 rounded-xl bg-white/60 text-center">
                        <p class="text-xs text-slate-500">Chambres</p>
                        <p class="font-bold">{{ $bien->nombre_chambres ?? '—' }}</p>
                    </div>
                </div>
                @if($bien->description)
                    <div class="prose prose-sm max-w-none">
                        <h3 class="font-bold text-slate-800 mb-2">Description</h3>
                        <p class="text-slate-600 whitespace-pre-line">{{ $bien->description }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="space-y-4">
        <div class="glass-card rounded-2xl p-5">
            <h3 class="font-bold text-slate-800 mb-3"><i class="bi bi-person-circle"></i> Propriétaire</h3>
            @if($bien->proprietaire)
                <a href="{{ route('clients.show', $bien->proprietaire) }}" class="block p-3 rounded-xl bg-white/60 hover:bg-white">
                    <p class="font-semibold">{{ $bien->proprietaire->nom_complet }}</p>
                    <p class="text-xs text-slate-500"><i class="bi bi-telephone"></i> {{ $bien->proprietaire->telephone }}</p>
                </a>
            @else
                <p class="text-sm text-slate-500">Aucun propriétaire assigné</p>
            @endif
        </div>

        <div class="glass-card rounded-2xl p-5">
            <h3 class="font-bold text-slate-800 mb-3"><i class="bi bi-tools"></i> Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('biens.edit', $bien) }}" class="block w-full text-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-400 to-orange-500 text-white font-semibold hover:-translate-y-0.5 transition"><i class="bi bi-pencil"></i> Modifier</a>
                <a href="{{ route('contrats.create', ['bien' => $bien->id]) }}" class="block w-full text-center px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 hover:bg-white font-semibold"><i class="bi bi-file-earmark-text"></i> Créer contrat</a>
                <a href="{{ route('visiteurs.create') }}" class="block w-full text-center px-4 py-2.5 rounded-xl bg-white/70 border border-white/80 hover:bg-white font-semibold"><i class="bi bi-calendar-plus"></i> Planifier visite</a>
                <form method="POST" action="{{ route('biens.destroy', $bien) }}" onsubmit="return confirm('Supprimer définitivement ce bien ?')">
                    @csrf @method('DELETE')
                    <button class="block w-full px-4 py-2.5 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 font-semibold"><i class="bi bi-trash"></i> Supprimer</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
