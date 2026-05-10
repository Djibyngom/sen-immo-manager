<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use App\Models\Contrat;
use App\Models\Locataire;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContratController extends Controller
{
    public function index(Request $request): View
    {
        $query = Contrat::with(['bien', 'locataire', 'agent'])->latest();
        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where(fn ($q) => $q->where('reference', 'like', "%$s%")
                ->orWhereHas('locataire', fn ($q2) => $q2->where('nom', 'like', "%$s%")->orWhere('prenom', 'like', "%$s%"))
                ->orWhereHas('bien', fn ($q2) => $q2->where('titre', 'like', "%$s%")));
        }
        if ($request->filled('etat')) $query->where('etat', $request->etat);
        if ($request->filled('type')) $query->where('type', $request->type);

        $contrats = $query->paginate(15)->withQueryString();
        return view('contrats.index', compact('contrats'));
    }

    public function create(): View
    {
        $biens = Bien::where('statut', 'disponible')->orderBy('titre')->get();
        $locataires = Locataire::orderBy('nom')->get();
        $agents = User::where('actif', true)->orderBy('nom')->get();
        return view('contrats.create', compact('biens', 'locataires', 'agents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateContrat($request);
        $data['reference'] = 'CTR-' . now()->format('Y') . '-' . strtoupper(Str::random(5));

        $contrat = Contrat::create($data);

        $bien = Bien::find($data['bien_id']);
        $bien->update(['statut' => $data['type'] === 'vente' ? 'vendu' : 'loue']);

        return redirect()->route('contrats.show', $contrat)->with('success', 'Contrat créé.');
    }

    public function show(Contrat $contrat): View
    {
        $contrat->load('bien', 'locataire', 'agent', 'paiements');
        return view('contrats.show', compact('contrat'));
    }

    public function edit(Contrat $contrat): View
    {
        $biens = Bien::orderBy('titre')->get();
        $locataires = Locataire::orderBy('nom')->get();
        $agents = User::where('actif', true)->orderBy('nom')->get();
        return view('contrats.edit', compact('contrat', 'biens', 'locataires', 'agents'));
    }

    public function update(Request $request, Contrat $contrat): RedirectResponse
    {
        $contrat->update($this->validateContrat($request));
        return redirect()->route('contrats.show', $contrat)->with('success', 'Contrat mis à jour.');
    }

    public function destroy(Contrat $contrat): RedirectResponse
    {
        if ($contrat->bien) {
            $contrat->bien->update(['statut' => 'disponible']);
        }
        $contrat->delete();
        return redirect()->route('contrats.index')->with('success', 'Contrat supprimé.');
    }

    private function validateContrat(Request $request): array
    {
        return $request->validate([
            'bien_id' => ['required', 'exists:biens,id'],
            'locataire_id' => ['required', 'exists:locataires,id'],
            'agent_id' => ['nullable', 'exists:users,id'],
            'type' => ['required', 'in:location,vente'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date', 'after:date_debut'],
            'montant' => ['required', 'numeric', 'min:0'],
            'frequence_paiement' => ['required', 'in:mensuel,trimestriel,semestriel,annuel'],
            'caution' => ['nullable', 'numeric', 'min:0'],
            'honoraires' => ['nullable', 'numeric', 'min:0'],
            'etat' => ['required', 'in:actif,resilie,expire,en_attente'],
            'conditions' => ['nullable', 'string'],
        ]);
    }
}
