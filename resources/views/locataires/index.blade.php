@extends('layouts.app')
@section('title', 'Locataires')
@section('subtitle', $locataires->total().' locataire(s)')
@section('content')
<div class="flex flex-col sm:flex-row gap-3 mb-5">
    <form method="GET" class="flex-1 relative">
        <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un locataire…"
               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
    </form>
    <a href="{{ route('locataires.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition"><i class="bi bi-plus-lg"></i> Nouveau locataire</a>
</div>

<div class="glass-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto scrollbar-thin">
        <table class="w-full text-sm">
            <thead class="bg-white/40 text-xs uppercase tracking-wider text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Locataire</th>
                    <th class="px-4 py-3 text-left">Téléphone</th>
                    <th class="px-4 py-3 text-left">Ville</th>
                    <th class="px-4 py-3 text-left">Profession</th>
                    <th class="px-4 py-3 text-center">Contrats</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/40">
                @forelse($locataires as $l)
                    <tr class="hover:bg-white/40 transition">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-rose-400 to-orange-500 text-white flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(mb_substr($l->prenom, 0, 1).mb_substr($l->nom, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $l->nom_complet }}</p>
                                    @if($l->email)<p class="text-xs text-slate-500">{{ $l->email }}</p>@endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $l->telephone }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $l->ville ?? '—' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $l->profession ?? '—' }}</td>
                        <td class="px-4 py-3 text-center"><span class="px-2 py-1 rounded-full bg-slate-100 text-slate-700 font-semibold text-xs">{{ $l->contrats_count }}</span></td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-1">
                                <a href="{{ route('locataires.show', $l) }}" class="w-8 h-8 rounded-lg bg-white/70 hover:bg-indigo-100 text-indigo-600 inline-flex items-center justify-center"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('locataires.edit', $l) }}" class="w-8 h-8 rounded-lg bg-white/70 hover:bg-amber-100 text-amber-600 inline-flex items-center justify-center"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('locataires.destroy', $l) }}" onsubmit="return confirm('Supprimer ?')" class="inline">@csrf @method('DELETE')
                                    <button class="w-8 h-8 rounded-lg bg-white/70 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-12 text-center text-slate-400"><i class="bi bi-person-x text-4xl"></i><p class="mt-2">Aucun locataire</p></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-6">{{ $locataires->links() }}</div>
@endsection
