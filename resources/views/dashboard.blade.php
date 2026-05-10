@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('subtitle', 'Vue d\'ensemble de votre activité')

@section('content')
@php
    $cards = [
        ['label' => 'Biens immobiliers', 'value' => $stats['biens'], 'sub' => $stats['biens_disponibles'].' disponibles', 'icon' => 'bi-house-door', 'gradient' => 'from-indigo-500 to-blue-500'],
        ['label' => 'Clients', 'value' => $stats['clients'], 'sub' => 'propriétaires & acheteurs', 'icon' => 'bi-people', 'gradient' => 'from-purple-500 to-pink-500'],
        ['label' => 'Locataires', 'value' => $stats['locataires'], 'sub' => 'enregistrés', 'icon' => 'bi-person-badge', 'gradient' => 'from-rose-500 to-orange-500'],
        ['label' => 'Contrats actifs', 'value' => $stats['contrats_actifs'], 'sub' => 'en cours', 'icon' => 'bi-file-earmark-check', 'gradient' => 'from-emerald-500 to-teal-500'],
    ];
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach($cards as $c)
        <div class="glass-card rounded-2xl p-5 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $c['label'] }}</p>
                    <p class="text-3xl font-bold text-slate-800 mt-1">{{ number_format($c['value'], 0, ',', ' ') }}</p>
                    <p class="text-xs text-slate-500 mt-1">{{ $c['sub'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br {{ $c['gradient'] }} flex items-center justify-center shadow-lg">
                    <i class="bi {{ $c['icon'] }} text-white text-xl"></i>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="glass-card rounded-2xl p-5 bg-gradient-to-br from-emerald-500/90 to-teal-500/90 text-white">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center"><i class="bi bi-graph-up-arrow text-2xl"></i></div>
            <div>
                <p class="text-xs uppercase tracking-wider text-white/80 font-semibold">Revenus du mois</p>
                <p class="text-2xl font-bold">{{ number_format($stats['revenus_mois'], 0, ',', ' ') }} €</p>
            </div>
        </div>
    </div>
    <div class="glass-card rounded-2xl p-5 bg-gradient-to-br from-blue-500/90 to-indigo-500/90 text-white">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center"><i class="bi bi-calendar-event text-2xl"></i></div>
            <div>
                <p class="text-xs uppercase tracking-wider text-white/80 font-semibold">Visites à venir</p>
                <p class="text-2xl font-bold">{{ $stats['visites_a_venir'] }}</p>
            </div>
        </div>
    </div>
    <div class="glass-card rounded-2xl p-5 bg-gradient-to-br from-rose-500/90 to-orange-500/90 text-white">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center"><i class="bi bi-exclamation-triangle text-2xl"></i></div>
            <div>
                <p class="text-xs uppercase tracking-wider text-white/80 font-semibold">Paiements en retard</p>
                <p class="text-2xl font-bold">{{ $stats['paiements_retard'] }}</p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <div class="lg:col-span-2 glass-card rounded-2xl p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-800">Revenus des 6 derniers mois</h2>
            <span class="text-xs text-slate-500">Paiements encaissés</span>
        </div>
        <canvas id="chartRevenus" height="120"></canvas>
    </div>
    <div class="glass-card rounded-2xl p-5">
        <h2 class="font-bold text-slate-800 mb-4">Répartition des biens</h2>
        <canvas id="chartTypes" height="200"></canvas>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="glass-card rounded-2xl p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-800">Derniers biens ajoutés</h2>
            <a href="{{ route('biens.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold">Voir tout →</a>
        </div>
        <div class="space-y-3">
            @forelse($derniers_biens as $bien)
                <a href="{{ route('biens.show', $bien) }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/60 transition">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center text-white font-bold">
                        <i class="bi bi-house-door"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-sm text-slate-800 truncate">{{ $bien->titre }}</p>
                        <p class="text-xs text-slate-500">{{ ucfirst($bien->type) }} · {{ $bien->ville }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-sm text-slate-800">{{ number_format($bien->prix, 0, ',', ' ') }} €</p>
                        <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded-full bg-{{ $bien->statut_couleur }}-100 text-{{ $bien->statut_couleur }}-700">{{ str_replace('_',' ',$bien->statut) }}</span>
                    </div>
                </a>
            @empty
                <p class="text-sm text-slate-400 text-center py-8">Aucun bien enregistré</p>
            @endforelse
        </div>
    </div>

    <div class="glass-card rounded-2xl p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold text-slate-800">Prochaines visites</h2>
            <a href="{{ route('visiteurs.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold">Voir tout →</a>
        </div>
        <div class="space-y-3">
            @forelse($prochaines_visites as $v)
                <a href="{{ route('visiteurs.show', $v) }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/60 transition">
                    <div class="flex flex-col items-center justify-center w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700">
                        <span class="text-[10px] uppercase font-bold">{{ $v->date_visite->translatedFormat('M') }}</span>
                        <span class="text-lg font-bold leading-none">{{ $v->date_visite->format('d') }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-sm text-slate-800 truncate">{{ $v->nom_complet }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $v->bien?->titre }} · {{ substr($v->heure_visite, 0, 5) }}</p>
                    </div>
                </a>
            @empty
                <p class="text-sm text-slate-400 text-center py-8">Aucune visite planifiée</p>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const revenus = @json($revenus_par_mois);
    new Chart(document.getElementById('chartRevenus'), {
        type: 'line',
        data: {
            labels: revenus.map(r => r.mois),
            datasets: [{
                label: 'Revenus',
                data: revenus.map(r => r.total),
                borderColor: '#3955ff',
                backgroundColor: ctx => {
                    const g = ctx.chart.ctx.createLinearGradient(0, 0, 0, 200);
                    g.addColorStop(0, 'rgba(57,85,255,0.4)'); g.addColorStop(1, 'rgba(57,85,255,0)');
                    return g;
                },
                fill: true, tension: 0.4, borderWidth: 3, pointRadius: 4, pointBackgroundColor: '#3955ff'
            }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });

    const repartition = @json($repartition_biens);
    new Chart(document.getElementById('chartTypes'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(repartition),
            datasets: [{
                data: Object.values(repartition),
                backgroundColor: ['#6366f1','#a855f7','#ec4899','#f59e0b','#10b981','#06b6d4'],
                borderWidth: 0,
            }]
        },
        options: { plugins: { legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 12 } } }, cutout: '65%' }
    });
</script>
@endpush
@endsection
