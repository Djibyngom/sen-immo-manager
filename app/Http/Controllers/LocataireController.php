<?php

namespace App\Http\Controllers;

use App\Models\Locataire;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocataireController extends Controller
{
    public function index(Request $request): View
    {
        $query = Locataire::withCount('contrats')->latest();
        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where(fn ($q) => $q->where('nom', 'like', "%$s%")
                ->orWhere('prenom', 'like', "%$s%")
                ->orWhere('email', 'like', "%$s%")
                ->orWhere('telephone', 'like', "%$s%"));
        }
        $locataires = $query->paginate(15)->withQueryString();
        return view('locataires.index', compact('locataires'));
    }

    public function create(): View
    {
        return view('locataires.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Locataire::create($this->validateLocataire($request));
        return redirect()->route('locataires.index')->with('success', 'Locataire ajouté.');
    }

    public function show(Locataire $locataire): View
    {
        $locataire->load('contrats.bien');
        return view('locataires.show', compact('locataire'));
    }

    public function edit(Locataire $locataire): View
    {
        return view('locataires.edit', compact('locataire'));
    }

    public function update(Request $request, Locataire $locataire): RedirectResponse
    {
        $locataire->update($this->validateLocataire($request));
        return redirect()->route('locataires.show', $locataire)->with('success', 'Locataire mis à jour.');
    }

    public function destroy(Locataire $locataire): RedirectResponse
    {
        $locataire->delete();
        return redirect()->route('locataires.index')->with('success', 'Locataire supprimé.');
    }

    private function validateLocataire(Request $request): array
    {
        return $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'telephone' => ['required', 'string', 'max:30'],
            'adresse' => ['nullable', 'string'],
            'code_postal' => ['nullable', 'string', 'max:15'],
            'ville' => ['nullable', 'string', 'max:100'],
            'date_naissance' => ['nullable', 'date'],
            'profession' => ['nullable', 'string', 'max:100'],
            'revenu_mensuel' => ['nullable', 'numeric', 'min:0'],
            'garant_nom' => ['nullable', 'string', 'max:100'],
            'garant_telephone' => ['nullable', 'string', 'max:30'],
            'piece_identite' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
