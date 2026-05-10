@extends('layouts.app')
@section('title', $user->nom_complet)
@section('content')
<div class="max-w-2xl glass-card rounded-2xl p-6">
    <div class="flex items-center gap-4 mb-5">
        <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-indigo-400 to-purple-500 text-white flex items-center justify-center font-bold text-2xl">{{ $user->initiales }}</div>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">{{ $user->nom_complet }}</h2>
            <div class="flex items-center gap-2 mt-1">
                @php $rc = ['admin'=>'rose','gestionnaire'=>'purple','agent'=>'blue'][$user->role] ?? 'slate'; @endphp
                <span class="text-xs uppercase font-bold px-2 py-1 rounded-full bg-{{ $rc }}-100 text-{{ $rc }}-700">{{ $user->role }}</span>
                @if($user->actif)<span class="text-xs uppercase font-bold px-2 py-1 rounded-full bg-emerald-100 text-emerald-700">Actif</span>
                @else<span class="text-xs uppercase font-bold px-2 py-1 rounded-full bg-slate-100 text-slate-700">Inactif</span>@endif
            </div>
        </div>
    </div>
    <div class="space-y-2 text-sm">
        <div class="p-3 rounded-xl bg-white/60"><i class="bi bi-envelope text-indigo-500"></i> {{ $user->email }}</div>
        @if($user->telephone)<div class="p-3 rounded-xl bg-white/60"><i class="bi bi-telephone text-indigo-500"></i> {{ $user->telephone }}</div>@endif
        @if($user->adresse)<div class="p-3 rounded-xl bg-white/60"><i class="bi bi-geo-alt text-indigo-500"></i> {{ $user->adresse }}</div>@endif
        <div class="p-3 rounded-xl bg-white/60"><i class="bi bi-calendar text-indigo-500"></i> Créé le {{ $user->created_at->format('d/m/Y') }}</div>
    </div>
    <div class="flex gap-2 mt-5">
        <a href="{{ route('users.edit', $user) }}" class="flex-1 text-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-400 to-orange-500 text-white font-semibold"><i class="bi bi-pencil"></i> Modifier</a>
        @if($user->id !== auth()->id())
            <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Supprimer ?')" class="flex-1">@csrf @method('DELETE')
                <button class="w-full px-4 py-2.5 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 font-semibold"><i class="bi bi-trash"></i> Supprimer</button>
            </form>
        @endif
    </div>
</div>
@endsection
