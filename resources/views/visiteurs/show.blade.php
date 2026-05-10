@extends('layouts.app')
@section('title', 'Visite : '.$visiteur->nom_complet)
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-start gap-4 mb-5">
            <div class="flex flex-col items-center justify-center w-20 h-20 rounded-2xl bg-gradient-to-br from-blue-400 to-indigo-500 text-white">
                <span class="text-xs uppercase font-bold">{{ $visiteur->date_visite->translatedFormat('M Y') }}</span>
                <span class="text-3xl font-bold leading-none">{{ $visiteur->date_visite->format('d') }}</span>
                <span class="text-xs">{{ substr($visiteur->heure_visite, 0, 5) }}</span>
            </div>
            <div class="flex-1">
                <h2 class="text-xl font-bold text-slate-800">{{ $visiteur->nom_complet }}</h2>
                <span class="text-xs uppercase font-bold px-2 py-1 rounded-full bg-{{ $visiteur->statut_couleur }}-100 text-{{ $visiteur->statut_couleur }}-700">{{ $visiteur->statut }}</span>
            </div>
        </div>
        <div class="space-y-2 text-sm">
            <div class="p-3 rounded-xl bg-white/60"><i class="bi bi-telephone text-indigo-500"></i> {{ $visiteur->telephone }}</div>
            @if($visiteur->email)<div class="p-3 rounded-xl bg-white/60"><i class="bi bi-envelope text-indigo-500"></i> {{ $visiteur->email }}</div>@endif
            @if($visiteur->agent)<div class="p-3 rounded-xl bg-white/60"><i class="bi bi-person-badge text-indigo-500"></i> Agent : {{ $visiteur->agent->nom_complet }}</div>@endif
            @if($visiteur->notes)<div class="p-3 rounded-xl bg-amber-50"><strong>Notes :</strong> {{ $visiteur->notes }}</div>@endif
        </div>
        <div class="flex gap-2 mt-5">
            <a href="{{ route('visiteurs.edit', $visiteur) }}" class="flex-1 text-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-400 to-orange-500 text-white font-semibold"><i class="bi bi-pencil"></i> Modifier</a>
            <form method="POST" action="{{ route('visiteurs.destroy', $visiteur) }}" onsubmit="return confirm('Supprimer ?')" class="flex-1">@csrf @method('DELETE')
                <button class="w-full px-4 py-2.5 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 font-semibold"><i class="bi bi-trash"></i> Supprimer</button>
            </form>
        </div>
    </div>

    @if($visiteur->bien)
        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="h-44 bg-gradient-to-br from-indigo-200 to-purple-200 relative">
                @if($visiteur->bien->image_principale)
                    <img src="{{ asset('storage/'.$visiteur->bien->image_principale) }}" class="w-full h-full object-cover" alt="">
                @else
                    <div class="w-full h-full flex items-center justify-center"><i class="bi bi-house text-6xl text-white/60"></i></div>
                @endif
            </div>
            <div class="p-5">
                <h3 class="font-bold text-slate-800">{{ $visiteur->bien->titre }}</h3>
                <p class="text-xs text-slate-500 mb-2"><i class="bi bi-geo-alt"></i> {{ $visiteur->bien->adresse }}</p>
                <p class="font-bold text-lg bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">{{ number_format($visiteur->bien->prix, 0, ',', ' ') }} €</p>
                <a href="{{ route('biens.show', $visiteur->bien) }}" class="block mt-3 text-center px-4 py-2 rounded-xl bg-indigo-50 text-indigo-700 font-semibold text-sm">Voir le bien</a>
            </div>
        </div>
    @endif
</div>
@endsection
