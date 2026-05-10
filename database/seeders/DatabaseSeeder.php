<?php

namespace Database\Seeders;

use App\Models\Bien;
use App\Models\Client;
use App\Models\Contrat;
use App\Models\Locataire;
use App\Models\Paiement;
use App\Models\User;
use App\Models\Visiteur;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'nom' => 'Admin', 'prenom' => 'Système',
            'email' => 'admin@immo-manager.com',
            'password' => Hash::make('Admin123!'),
            'role' => 'admin',
            'telephone' => '+221 77 000 00 00',
            'adresse' => 'Dakar, Sénégal',
            'actif' => true,
        ]);

        $agent = User::create([
            'nom' => 'Diop', 'prenom' => 'Aminata',
            'email' => 'agent@immo-manager.com',
            'password' => Hash::make('Agent123!'),
            'role' => 'agent',
            'telephone' => '+221 77 123 45 67',
            'actif' => true,
        ]);

        User::create([
            'nom' => 'Ndiaye', 'prenom' => 'Moussa',
            'email' => 'gestionnaire@immo-manager.com',
            'password' => Hash::make('Gest123!'),
            'role' => 'gestionnaire',
            'telephone' => '+221 77 555 33 22',
            'actif' => true,
        ]);

        $clients = collect([
            ['type' => 'particulier', 'nom' => 'Sarr', 'prenom' => 'Fatou', 'telephone' => '+221 77 111 22 33', 'email' => 'fatou.sarr@example.com', 'ville' => 'Dakar', 'code_postal' => '10000'],
            ['type' => 'particulier', 'nom' => 'Ba', 'prenom' => 'Cheikh', 'telephone' => '+221 78 222 33 44', 'email' => 'cheikh.ba@example.com', 'ville' => 'Thiès', 'code_postal' => '21000'],
            ['type' => 'professionnel', 'nom' => 'Senghor', 'prenom' => 'Pierre', 'societe' => 'Senghor Immobilier SARL', 'telephone' => '+221 33 800 12 34', 'email' => 'contact@senghor-immo.sn', 'ville' => 'Dakar'],
            ['type' => 'particulier', 'nom' => 'Diallo', 'prenom' => 'Mariama', 'telephone' => '+221 76 444 55 66', 'ville' => 'Saint-Louis'],
            ['type' => 'professionnel', 'nom' => 'Faye', 'societe' => 'Atlantique Properties', 'telephone' => '+221 33 900 88 77', 'email' => 'info@atlantique-prop.sn', 'ville' => 'Mbour'],
        ])->map(fn ($c) => Client::create($c));

        $biensData = [
            ['titre' => 'Villa moderne avec piscine', 'type' => 'villa', 'transaction' => 'vente', 'superficie' => 320, 'nombre_pieces' => 7, 'nombre_chambres' => 5, 'nombre_sdb' => 3, 'adresse' => 'Almadies, Cité Keur Gorgui', 'code_postal' => '10000', 'ville' => 'Dakar', 'prix' => 285000000, 'statut' => 'disponible', 'description' => 'Magnifique villa contemporaine avec piscine, jardin paysager, et finitions haut de gamme. Idéale pour famille.'],
            ['titre' => 'Appartement F4 vue mer', 'type' => 'appartement', 'transaction' => 'location', 'superficie' => 110, 'nombre_pieces' => 4, 'nombre_chambres' => 3, 'nombre_sdb' => 2, 'adresse' => 'Corniche Ouest, Résidence Atlantique', 'code_postal' => '10000', 'ville' => 'Dakar', 'prix' => 1200000, 'statut' => 'disponible', 'description' => 'Appartement spacieux et lumineux avec une vue imprenable sur l\'océan.'],
            ['titre' => 'Maison familiale T5', 'type' => 'maison', 'transaction' => 'vente', 'superficie' => 180, 'nombre_pieces' => 5, 'nombre_chambres' => 4, 'nombre_sdb' => 2, 'adresse' => 'Sicap Liberté 6', 'code_postal' => '10000', 'ville' => 'Dakar', 'prix' => 95000000, 'statut' => 'disponible'],
            ['titre' => 'Bureau open-space Plateau', 'type' => 'bureau', 'transaction' => 'location', 'superficie' => 250, 'nombre_pieces' => 1, 'adresse' => 'Avenue Léopold Sédar Senghor', 'code_postal' => '10000', 'ville' => 'Dakar', 'prix' => 2500000, 'statut' => 'loue'],
            ['titre' => 'Studio meublé centre-ville', 'type' => 'appartement', 'transaction' => 'location', 'superficie' => 35, 'nombre_pieces' => 1, 'nombre_chambres' => 1, 'nombre_sdb' => 1, 'adresse' => 'Plateau, Rue Vincens', 'code_postal' => '10000', 'ville' => 'Dakar', 'prix' => 400000, 'statut' => 'disponible'],
            ['titre' => 'Terrain constructible 500m²', 'type' => 'terrain', 'transaction' => 'vente', 'superficie' => 500, 'adresse' => 'Saly Portudal, Zone résidentielle', 'code_postal' => '23000', 'ville' => 'Mbour', 'prix' => 45000000, 'statut' => 'disponible'],
            ['titre' => 'Local commercial Sandaga', 'type' => 'local', 'transaction' => 'location', 'superficie' => 80, 'adresse' => 'Marché Sandaga, Rue 11', 'code_postal' => '10000', 'ville' => 'Dakar', 'prix' => 850000, 'statut' => 'disponible'],
            ['titre' => 'Duplex avec terrasse', 'type' => 'appartement', 'transaction' => 'vente', 'superficie' => 145, 'nombre_pieces' => 5, 'nombre_chambres' => 3, 'nombre_sdb' => 2, 'adresse' => 'Mermoz Pyrotechnie', 'code_postal' => '10000', 'ville' => 'Dakar', 'prix' => 120000000, 'statut' => 'reserve'],
        ];

        $biens = collect($biensData)->map(function ($b) use ($clients) {
            $b['reference'] = 'BIEN-' . strtoupper(Str::random(6));
            $b['proprietaire_id'] = $clients->random()->id;
            return Bien::create($b);
        });

        $locataires = collect([
            ['nom' => 'Mbaye', 'prenom' => 'Ousmane', 'telephone' => '+221 77 666 11 22', 'email' => 'ousmane.mbaye@example.com', 'ville' => 'Dakar', 'profession' => 'Ingénieur informatique', 'revenu_mensuel' => 850000, 'garant_nom' => 'Père Mbaye', 'garant_telephone' => '+221 77 999 88 77', 'date_naissance' => '1992-03-14'],
            ['nom' => 'Cissé', 'prenom' => 'Awa', 'telephone' => '+221 78 333 44 55', 'email' => 'awa.cisse@example.com', 'ville' => 'Dakar', 'profession' => 'Médecin', 'revenu_mensuel' => 1200000, 'date_naissance' => '1988-07-22'],
            ['nom' => 'Touré', 'prenom' => 'Ibrahima', 'telephone' => '+221 76 777 88 99', 'ville' => 'Dakar', 'profession' => 'Consultant', 'revenu_mensuel' => 950000, 'date_naissance' => '1985-11-30'],
            ['nom' => 'Diagne', 'prenom' => 'Khady', 'telephone' => '+221 77 888 99 00', 'email' => 'khady.diagne@example.com', 'ville' => 'Pikine', 'profession' => 'Professeure', 'revenu_mensuel' => 600000, 'date_naissance' => '1990-05-18'],
        ])->map(fn ($l) => Locataire::create($l));

        // Active contract on the "loué" bureau
        $bureauLoue = $biens->where('statut', 'loue')->first();
        if ($bureauLoue) {
            $contrat = Contrat::create([
                'reference' => 'CTR-' . now()->year . '-' . strtoupper(Str::random(5)),
                'bien_id' => $bureauLoue->id,
                'locataire_id' => $locataires->first()->id,
                'agent_id' => $agent->id,
                'type' => 'location',
                'date_debut' => Carbon::now()->subMonths(4),
                'date_fin' => Carbon::now()->addMonths(8),
                'montant' => $bureauLoue->prix,
                'frequence_paiement' => 'mensuel',
                'caution' => $bureauLoue->prix * 2,
                'honoraires' => $bureauLoue->prix,
                'etat' => 'actif',
                'conditions' => 'Bail commercial 3/6/9. Loyer payable d\'avance le 5 de chaque mois.',
            ]);

            for ($i = 4; $i >= 1; $i--) {
                Paiement::create([
                    'reference' => 'PAY-' . now()->subMonths($i)->format('Ymd') . '-' . strtoupper(Str::random(4)),
                    'contrat_id' => $contrat->id,
                    'montant' => $contrat->montant,
                    'date_paiement' => Carbon::now()->subMonths($i)->startOfMonth()->addDays(4),
                    'methode' => 'virement',
                    'statut' => 'paye',
                    'periode' => Carbon::now()->subMonths($i)->translatedFormat('F Y'),
                ]);
            }
        }

        // Some visites
        Visiteur::create([
            'nom' => 'Sow', 'prenom' => 'Aliou', 'telephone' => '+221 77 010 20 30',
            'email' => 'aliou.sow@example.com', 'bien_id' => $biens->first()->id,
            'agent_id' => $agent->id, 'date_visite' => Carbon::now()->addDays(2),
            'heure_visite' => '14:30:00', 'statut' => 'planifiee',
            'notes' => 'Visite intéressée — prévoir documentation.',
        ]);
        Visiteur::create([
            'nom' => 'Ndoye', 'prenom' => 'Aïssatou', 'telephone' => '+221 78 040 50 60',
            'bien_id' => $biens->skip(1)->first()->id,
            'agent_id' => $agent->id, 'date_visite' => Carbon::now()->addDays(5),
            'heure_visite' => '10:00:00', 'statut' => 'planifiee',
        ]);
        Visiteur::create([
            'nom' => 'Gueye', 'prenom' => 'Modou', 'telephone' => '+221 76 070 80 90',
            'bien_id' => $biens->skip(2)->first()->id,
            'agent_id' => $agent->id, 'date_visite' => Carbon::now()->subDays(3),
            'heure_visite' => '16:00:00', 'statut' => 'effectuee',
            'notes' => 'Très intéressé. Souhaite faire une offre.',
        ]);
    }
}
