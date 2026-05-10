@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('subtitle', $users->total().' compte(s)')
@section('content')
<div class="flex flex-col sm:flex-row gap-3 mb-5">
    <form method="GET" class="flex-1 flex gap-2">
        <div class="flex-1 relative">
            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher…" class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white/70 border border-white/80 focus:border-indigo-400 outline-none">
        </div>
        <select name="role" class="px-3 py-2.5 rounded-xl bg-white/70 border border-white/80 outline-none">
            <option value="">Tous rôles</option>
            @foreach(['admin','gestionnaire','agent'] as $r)<option value="{{ $r }}" @selected(request('role')===$r)>{{ ucfirst($r) }}</option>@endforeach
        </select>
        <button class="px-4 py-2.5 rounded-xl bg-slate-800 text-white"><i class="bi bi-funnel"></i></button>
    </form>
    <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-500 to-purple-500 text-white font-semibold shadow-lg shadow-indigo-500/30 hover:-translate-y-0.5 transition"><i class="bi bi-plus-lg"></i> Nouvel utilisateur</a>
</div>

<div class="glass-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto scrollbar-thin">
        <table class="w-full text-sm">
            <thead class="bg-white/40 text-xs uppercase tracking-wider text-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">Utilisateur</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="px-4 py-3 text-left">Rôle</th>
                    <th class="px-4 py-3 text-left">Téléphone</th>
                    <th class="px-4 py-3 text-center">Statut</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/40">
                @forelse($users as $u)
                    <tr class="hover:bg-white/40 transition">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-400 to-purple-500 text-white flex items-center justify-center font-bold text-xs">{{ $u->initiales }}</div>
                                <p class="font-semibold">{{ $u->nom_complet }}</p>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $u->email }}</td>
                        <td class="px-4 py-3">
                            @php $rc = ['admin'=>'rose','gestionnaire'=>'purple','agent'=>'blue'][$u->role] ?? 'slate'; @endphp
                            <span class="text-[10px] uppercase font-bold px-2 py-1 rounded-full bg-{{ $rc }}-100 text-{{ $rc }}-700">{{ $u->role }}</span>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $u->telephone ?? '—' }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($u->actif)<span class="text-[10px] uppercase font-bold px-2 py-1 rounded-full bg-emerald-100 text-emerald-700">Actif</span>
                            @else<span class="text-[10px] uppercase font-bold px-2 py-1 rounded-full bg-slate-100 text-slate-700">Inactif</span>@endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex gap-1">
                                <a href="{{ route('users.show', $u) }}" class="w-8 h-8 rounded-lg bg-white/70 hover:bg-indigo-100 text-indigo-600 inline-flex items-center justify-center"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('users.edit', $u) }}" class="w-8 h-8 rounded-lg bg-white/70 hover:bg-amber-100 text-amber-600 inline-flex items-center justify-center"><i class="bi bi-pencil"></i></a>
                                @if($u->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Supprimer ?')" class="inline">@csrf @method('DELETE')
                                        <button class="w-8 h-8 rounded-lg bg-white/70 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-12 text-center text-slate-400">Aucun utilisateur</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-6">{{ $users->links() }}</div>
@endsection
