<?php

namespace App\Http\Controllers;

use App\Models\Contrat;
use App\Models\Paiement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaiementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Paiement::with('contrat.locataire', 'contrat.bien')->latest('date_paiement');
        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where('reference', 'like', "%$s%")
                ->orWhereHas('contrat.locataire', fn ($q) => $q->where('nom', 'like', "%$s%"));
        }
        if ($request->filled('statut')) $query->where('statut', $request->statut);
        if ($request->filled('methode')) $query->where('methode', $request->methode);

        $paiements = $query->paginate(15)->withQueryString();
        return view('paiements.index', compact('paiements'));
    }

    public function create(): View
    {
        $contrats = Contrat::with('locataire', 'bien')->where('etat', 'actif')->get();
        return view('paiements.create', compact('contrats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePaiement($request);
        $data['reference'] = 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        Paiement::create($data);
        return redirect()->route('paiements.index')->with('success', 'Paiement enregistré.');
    }

    public function show(Paiement $paiement): View
    {
        $paiement->load('contrat.locataire', 'contrat.bien');
        return view('paiements.show', compact('paiement'));
    }

    public function edit(Paiement $paiement): View
    {
        $contrats = Contrat::with('locataire', 'bien')->get();
        return view('paiements.edit', compact('paiement', 'contrats'));
    }

    public function update(Request $request, Paiement $paiement): RedirectResponse
    {
        $paiement->update($this->validatePaiement($request));
        return redirect()->route('paiements.show', $paiement)->with('success', 'Paiement mis à jour.');
    }

    public function destroy(Paiement $paiement): RedirectResponse
    {
        $paiement->delete();
        return redirect()->route('paiements.index')->with('success', 'Paiement supprimé.');
    }

    private function validatePaiement(Request $request): array
    {
        return $request->validate([
            'contrat_id' => ['required', 'exists:contrats,id'],
            'montant' => ['required', 'numeric', 'min:0'],
            'date_paiement' => ['required', 'date'],
            'date_echeance' => ['nullable', 'date'],
            'methode' => ['required', 'in:especes,carte,virement,cheque,mobile_money'],
            'statut' => ['required', 'in:paye,en_attente,en_retard,annule'],
            'periode' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
