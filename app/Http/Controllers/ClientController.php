<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View
    {
        $query = Client::withCount('biens')->latest();
        if ($request->filled('search')) {
            $s = $request->string('search');
            $query->where(fn ($q) => $q->where('nom', 'like', "%$s%")
                ->orWhere('prenom', 'like', "%$s%")
                ->orWhere('societe', 'like', "%$s%")
                ->orWhere('email', 'like', "%$s%")
                ->orWhere('telephone', 'like', "%$s%"));
        }
        if ($request->filled('type')) $query->where('type', $request->type);

        $clients = $query->paginate(15)->withQueryString();
        return view('clients.index', compact('clients'));
    }

    public function create(): View
    {
        return view('clients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Client::create($this->validateClient($request));
        return redirect()->route('clients.index')->with('success', 'Client ajouté.');
    }

    public function show(Client $client): View
    {
        $client->load('biens');
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $client->update($this->validateClient($request));
        return redirect()->route('clients.show', $client)->with('success', 'Client mis à jour.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client supprimé.');
    }

    private function validateClient(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'in:particulier,professionnel'],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['nullable', 'string', 'max:100'],
            'societe' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'telephone' => ['required', 'string', 'max:30'],
            'adresse' => ['nullable', 'string'],
            'code_postal' => ['nullable', 'string', 'max:15'],
            'ville' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
