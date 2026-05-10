<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BienController extends Controller
{
    public function index(Request $request): View
    {
        $query = Bien::with('proprietaire')->latest();

        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where(fn ($q) => $q->where('titre', 'like', "%$s%")
                ->orWhere('reference', 'like', "%$s%")
                ->orWhere('ville', 'like', "%$s%")
                ->orWhere('adresse', 'like', "%$s%"));
        }
        if ($request->filled('type')) $query->where('type', $request->type);
        if ($request->filled('statut')) $query->where('statut', $request->statut);
        if ($request->filled('transaction')) $query->where('transaction', $request->transaction);

        $biens = $query->paginate(12)->withQueryString();
        return view('biens.index', compact('biens'));
    }

    public function create(): View
    {
        $clients = Client::orderBy('nom')->get();
        return view('biens.create', compact('clients'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBien($request);
        $data['reference'] = 'BIEN-' . strtoupper(Str::random(6));

        if ($request->hasFile('image_principale')) {
            $data['image_principale'] = $request->file('image_principale')->store('biens', 'public');
        }

        Bien::create($data);
        return redirect()->route('biens.index')->with('success', 'Bien créé avec succès.');
    }

    public function show(Bien $bien): View
    {
        $bien->load('proprietaire', 'contrats.locataire', 'visiteurs');
        return view('biens.show', compact('bien'));
    }

    public function edit(Bien $bien): View
    {
        $clients = Client::orderBy('nom')->get();
        return view('biens.edit', compact('bien', 'clients'));
    }

    public function update(Request $request, Bien $bien): RedirectResponse
    {
        $data = $this->validateBien($request);

        if ($request->hasFile('image_principale')) {
            if ($bien->image_principale) Storage::disk('public')->delete($bien->image_principale);
            $data['image_principale'] = $request->file('image_principale')->store('biens', 'public');
        }

        $bien->update($data);
        return redirect()->route('biens.show', $bien)->with('success', 'Bien mis à jour.');
    }

    public function destroy(Bien $bien): RedirectResponse
    {
        if ($bien->image_principale) Storage::disk('public')->delete($bien->image_principale);
        $bien->delete();
        return redirect()->route('biens.index')->with('success', 'Bien supprimé.');
    }

    private function validateBien(Request $request): array
    {
        return $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:appartement,maison,villa,bureau,local,terrain'],
            'transaction' => ['required', 'in:location,vente'],
            'superficie' => ['required', 'numeric', 'min:0'],
            'nombre_pieces' => ['nullable', 'integer', 'min:0'],
            'nombre_chambres' => ['nullable', 'integer', 'min:0'],
            'nombre_sdb' => ['nullable', 'integer', 'min:0'],
            'adresse' => ['required', 'string'],
            'code_postal' => ['nullable', 'string', 'max:15'],
            'ville' => ['required', 'string', 'max:100'],
            'prix' => ['required', 'numeric', 'min:0'],
            'statut' => ['required', 'in:disponible,reserve,loue,vendu,en_entretien'],
            'description' => ['nullable', 'string'],
            'image_principale' => ['nullable', 'image', 'max:5120'],
            'proprietaire_id' => ['nullable', 'exists:clients,id'],
        ]);
    }
}
