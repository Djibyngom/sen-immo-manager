<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use App\Models\User;
use App\Models\Visiteur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisiteurController extends Controller
{
    public function index(Request $request): View
    {
        $query = Visiteur::with('bien', 'agent')->latest('date_visite');
        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where(fn ($q) => $q->where('nom', 'like', "%$s%")
                ->orWhere('prenom', 'like', "%$s%")
                ->orWhere('telephone', 'like', "%$s%"));
        }
        if ($request->filled('statut')) $query->where('statut', $request->statut);

        $visiteurs = $query->paginate(15)->withQueryString();
        return view('visiteurs.index', compact('visiteurs'));
    }

    public function create(): View
    {
        $biens = Bien::where('statut', 'disponible')->orderBy('titre')->get();
        $agents = User::where('actif', true)->orderBy('nom')->get();
        return view('visiteurs.create', compact('biens', 'agents'));
    }

    public function store(Request $request): RedirectResponse
    {
        Visiteur::create($this->validateVisiteur($request));
        return redirect()->route('visiteurs.index')->with('success', 'Visite planifiée.');
    }

    public function show(Visiteur $visiteur): View
    {
        $visiteur->load('bien', 'agent');
        return view('visiteurs.show', compact('visiteur'));
    }

    public function edit(Visiteur $visiteur): View
    {
        $biens = Bien::orderBy('titre')->get();
        $agents = User::where('actif', true)->orderBy('nom')->get();
        return view('visiteurs.edit', compact('visiteur', 'biens', 'agents'));
    }

    public function update(Request $request, Visiteur $visiteur): RedirectResponse
    {
        $visiteur->update($this->validateVisiteur($request));
        return redirect()->route('visiteurs.show', $visiteur)->with('success', 'Visite mise à jour.');
    }

    public function destroy(Visiteur $visiteur): RedirectResponse
    {
        $visiteur->delete();
        return redirect()->route('visiteurs.index')->with('success', 'Visite supprimée.');
    }

    private function validateVisiteur(Request $request): array
    {
        return $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'telephone' => ['required', 'string', 'max:30'],
            'bien_id' => ['required', 'exists:biens,id'],
            'agent_id' => ['nullable', 'exists:users,id'],
            'date_visite' => ['required', 'date'],
            'heure_visite' => ['required', 'date_format:H:i'],
            'statut' => ['required', 'in:planifiee,effectuee,annulee,converti'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
