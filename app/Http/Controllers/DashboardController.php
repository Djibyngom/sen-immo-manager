<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use App\Models\Client;
use App\Models\Contrat;
use App\Models\Locataire;
use App\Models\Paiement;
use App\Models\Visiteur;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'biens' => Bien::count(),
            'biens_disponibles' => Bien::where('statut', 'disponible')->count(),
            'clients' => Client::count(),
            'locataires' => Locataire::count(),
            'contrats_actifs' => Contrat::where('etat', 'actif')->count(),
            'visites_a_venir' => Visiteur::where('statut', 'planifiee')
                ->whereDate('date_visite', '>=', now())->count(),
            'revenus_mois' => Paiement::where('statut', 'paye')
                ->whereMonth('date_paiement', now()->month)
                ->whereYear('date_paiement', now()->year)
                ->sum('montant'),
            'paiements_retard' => Paiement::where('statut', 'en_retard')->count(),
        ];

        $derniers_biens = Bien::latest()->take(5)->get();
        $prochaines_visites = Visiteur::with('bien')
            ->where('statut', 'planifiee')
            ->whereDate('date_visite', '>=', now())
            ->orderBy('date_visite')
            ->take(5)
            ->get();
        $derniers_paiements = Paiement::with('contrat.locataire')
            ->latest('date_paiement')
            ->take(5)
            ->get();

        $revenus_par_mois = collect(range(5, 0))->map(function ($i) {
            $date = Carbon::now()->subMonths($i);
            return [
                'mois' => $date->translatedFormat('M Y'),
                'total' => (float) Paiement::where('statut', 'paye')
                    ->whereMonth('date_paiement', $date->month)
                    ->whereYear('date_paiement', $date->year)
                    ->sum('montant'),
            ];
        });

        $repartition_biens = Bien::selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return view('dashboard', compact(
            'stats', 'derniers_biens', 'prochaines_visites',
            'derniers_paiements', 'revenus_par_mois', 'repartition_biens'
        ));
    }
}
