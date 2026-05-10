@extends('layouts.app')
@section('title', $client->nom_complet)
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 space-y-4">
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-start gap-4 mb-4">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-400 to-purple-500 text-white flex items-center justify-center font-bold text-xl">
                    {{ strtoupper(mb_substr($client->prenom ?? $client->nom, 0, 1).mb_substr($client->nom, 0, 1)) }}
                </div>
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-slate-800">{{ $client->nom_complet }}</h2>
                    <span class="text-xs uppercase font-bold px-2 py-1 rounded-full {{ $client->type === 'professionnel' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">{{ $client->type }}</span>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                <div class="p-3 rounded-xl bg-white/60"><i class="bi bi-telephone text-indigo-500"></i> {{ $client->telephone }}</div>
                @if($client->email)<div class="p-3 rounded-xl bg-white/60"><i class="bi bi-envelope text-indigo-500"></i> {{ $client->email }}</div>@endif
                @if($client->ville)<div class="p-3 rounded-xl bg-white/60"><i class="bi bi-geo-alt text-indigo-500"></i> {{ $client->ville }} {{ $client->code_postal }}</div>@endif
                @if($client->adresse)<div class="p-3 rounded-xl bg-white/60 md:col-span-2"><i class="bi bi-pin-map text-indigo-500"></i> {{ $client->adresse }}</div>@endif
                @if($client->notes)<div class="p-3 rounded-xl bg-amber-50 md:col-span-2"><strong>Notes :</strong> {{ $client->notes }}</div>@endif
            </div>
        </div>

        <div class="glass-card rounded-2xl p-6">
            <h3 class="font-bold text-slate-800 mb-3">Biens du client ({{ $client->biens->count() }})</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @forelse($client->biens as $bien)
                    <a href="{{ route('biens.show', $bien) }}" class="flex items-center gap-3 p-3 rounded-xl bg-white/60 hover:bg-white">
                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-400 to-purple-500 text-white flex items-center justify-center"><i class="bi bi-house"></i></div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold truncate">{{ $bien->titre }}</p>
                            <p class="text-xs text-slate-500">{{ $bien->ville }} · {{ number_format($bien->prix, 0, ',', ' ') }} €</p>
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-slate-400">Aucun bien</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-3">
        <a href="{{ route('clients.edit', $client) }}" class="block text-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-400 to-orange-500 text-white font-semibold"><i class="bi bi-pencil"></i> Modifier</a>
        <form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')
            <button class="w-full px-4 py-2.5 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 font-semibold"><i class="bi bi-trash"></i> Supprimer</button>
        </form>
    </div>
</div>
@endsection
