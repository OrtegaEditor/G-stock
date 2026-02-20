<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CommandeClient;
use App\Models\CommandeFournisseur;
use App\Models\Produit;
use App\Models\ConcernerCClient;
use App\Models\ConcernerCFour;
use Barrier;
use Barryvdh\DomPDF\Facade\Pdf;


class CommandeController extends Controller
{
    public function create()
    {
        $clients = \App\Models\Client::all(['id', 'nom']);
        $fournisseurs = \App\Models\Fournisseur::where('actif', true)->get(['id', 'nom']);
        $produits = \App\Models\Produit::all(['id', 'libelle', 'prix_unitaire_achat']);

        // Récupère le panier de la session (ou vide)
        $panier = session('panier', []);

        return view('commandes.create', compact('clients', 'fournisseurs', 'produits', 'panier'));
    }

    // Ajouter une ligne au panier (POST)
    public function addLine(Request $request)
    {
        $validated = $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'quantite'   => 'required|numeric|min:1',
        ]);

        $panier = session('panier', []);

        $produit = Produit::find($validated['produit_id']);
        $prix = $produit->prix_unitaire_achat ?? 0;

        $panier[] = [
            'produit_id' => $validated['produit_id'],
            'libelle'    => $produit->libelle,
            'quantite'   => $validated['quantite'],
            'prix'       => $prix,
            'total'      => $prix * $validated['quantite'],
        ];

        session(['panier' => $panier]);

        return redirect()->route('commandes.create')
                         ->with('success_line', 'Produit ajouté au panier !');
    }

    // Supprimer une ligne du panier
    public function removeLine($index)
    {
        $panier = session('panier', []);

        if (isset($panier[$index])) {
            unset($panier[$index]);
            session(['panier' => array_values($panier)]);
        }

        return redirect()->route('commandes.create')
                         ->with('success_line', 'Produit supprimé du panier !');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type_commande'       => 'required|in:client,fournisseur',
            'reference'           => 'nullable|string|max:255',
            'date'                => 'required|date',
            'client_fournisseur_id' => 'required|integer',
        ]);

        $panier = session('panier', []);
        $montant_total = 0;

        if (empty($panier)) {
            return redirect()->route('commandes.create')
                             ->with('error', 'Aucun produit dans le panier.');
        }

        if ($validated['type_commande'] === 'client') {
            $commande = CommandeClient::create([
                'client_id'       => $validated['client_fournisseur_id'],
                'date_commande'   => $validated['date'],
                'reference'       => $validated['reference'] ?? null,
                'statut'          => 'validee',
                'montant_total'   => 0,
            ]);

            foreach ($panier as $ligne) {
                $montant_ligne = $ligne['prix'] * $ligne['quantite'];

                ConcernerCClient::create([
                    'commande_client_id' => $commande->id,
                    'produit_id'         => $ligne['produit_id'],
                    'quantite'           => $ligne['quantite'],
                    'prix_unitaire'      => $ligne['prix'],
                    'montant_ligne'      => $montant_ligne,
                ]);

                $montant_total += $montant_ligne;
            }

            $commande->update(['montant_total' => $montant_total]);

            $message = 'Commande client créée et validée avec succès !';
        } else {
            $commande = CommandeFournisseur::create([
                'fournisseur_id'  => $validated['client_fournisseur_id'],
                'date_commande'   => $validated['date'],
                'reference'       => $validated['reference'] ?? null,
                'statut'          => 'en_attente',
                'montant_total'   => 0,
            ]);

            foreach ($panier as $ligne) {
                $montant_ligne = $ligne['prix'] * $ligne['quantite'];

                ConcernerCFour::create([
                    'commande_fournisseur_id' => $commande->id,
                    'produit_id'              => $ligne['produit_id'],
                    'quantite'                => $ligne['quantite'],
                    'prix_unitaire'           => $ligne['prix'],
                    'montant_ligne'           => $montant_ligne,
                ]);

                $montant_total += $montant_ligne;
            }

            $commande->update(['montant_total' => $montant_total]);

            $message = 'Commande fournisseur créée avec succès (en attente) !';
        }

        // Vider le panier après validation
        session()->forget('panier');

        return redirect()->route('commandes.create')
                         ->with('success', $message);
    }



    /**
 * Afficher les commandes fournisseurs (Bon de commande)
 */
public function bonCommande()
{
    $commandes = CommandeFournisseur::with('fournisseur')
        ->orderByRaw("FIELD(statut, 'en_attente', 'terminee')") // en_attente en haut
        ->orderBy('date_commande', 'desc')
        ->paginate(10);

    return view('etat.bon_commande', compact('commandes'));
}

/**
 * Afficher les commandes clients (Bon de livraison)
 */
public function bonLivraison()
{
    $commandes = CommandeClient::with('client')
        ->orderByRaw("FIELD(statut, 'validee', 'livree')") // validee en haut
        ->orderBy('date_commande', 'desc')
        ->paginate(10);

    return view('etat.bon_livraison', compact('commandes'));
}



public function livrerClient($id)
{
    $commande = \App\Models\CommandeClient::findOrFail($id);
    $commande->update(['statut' => 'livree']);

    // Note : La génération de facture sera ajoutée ici plus tard (Étape 5)

    // 2. MISE À JOUR DES STOCKS
    foreach ($commande->lignes as $ligne) {
        $produit = \App\Models\Produit::find($ligne->produit_id);

        if ($produit) {
            // On soustrait la quantité commandée du stock actuel
            $produit->stock_actuel -= $ligne->quantite;

            // Sécurité optionnelle : éviter les stocks négatifs
            if ($produit->stock_actuel < 0) {
                $produit->stock_actuel = 0;
            }

            $produit->save();
        }
    }

    // 3. Changement de statut de la commande
    $commande->statut = 'livree';
    $commande->save();

    return redirect()->back()->with('success', 'Commande livrée et stocks mis à jour avec succès.');
}



// public function terminerFournisseur($id)
// {
    // $commande = \App\Models\CommandeFournisseur::findOrFail($id);
    // $commande->update(['statut' => 'terminee']);

    // return back()->with('success', 'La commande fournisseur est désormais terminée.');

    public function terminerFournisseur($id)
{
    // 1. On récupère la commande fournisseur avec ses lignes
    // Assure-toi que le modèle est bien CommandeFournisseur
    $commande = \App\Models\CommandeFournisseur::with('lignes')->findOrFail($id);

    // Sécurité : On ne traite pas une commande déjà terminée
    if ($commande->statut === 'Terminé') {
        return redirect()->back()->with('error', 'Cette commande est déjà terminée.');
    }

    // 2. MISE À JOUR DES STOCKS (ENTRÉE)
    foreach ($commande->lignes as $ligne) {
        $produit = \App\Models\Produit::find($ligne->produit_id);

        if ($produit) {
            // On AJOUTE la quantité reçue au stock actuel
            $produit->stock_actuel += $ligne->quantite;
            $produit->save();
        }
    }

    // 3. Changement de statut
    $commande->statut = 'Terminé';
    $commande->save();

    return redirect()->back()->with('success', 'Commande réceptionnée. Le stock a été augmenté.');
}




// }



public function showClient($id)
{
    // Utilise le nom EXACT du modèle : commande_clients
    $commande = \App\Models\commande_clients::with(['client', 'lignes.produit'])->findOrFail($id);
    return view('etat.show_client', compact('commande'));
}

public function imprimerLivraison($id)
{
    $commande = \App\Models\commande_clients::with(['client', 'lignes.produit'])->findOrFail($id);

    // On utilise une vue spécifique pour le PDF (qu'on va créer juste après)
    $pdf = Pdf::loadView('etat.pdf_livraison', compact('commande'));

    // On force le téléchargement avec un nom de fichier clair
    return $pdf->download('bon_livraison_'.$commande->id.'.pdf');
}

public function imprimerCommande($id)
{
    $commande = \App\Models\CommandeFournisseur::with(['fournisseur', 'lignes.produit'])->findOrFail($id);

    $pdf = Pdf::loadView('etat.pdf_boncommande', compact('commande'));

    return $pdf->download('bon_commande_'.$commande->id.'.pdf');

}


public function showFournisseur($id)
{
    // Charge la commande avec son fournisseur et les produits de chaque ligne
    $commande = \App\Models\CommandeFournisseur::with(['fournisseur', 'lignes.produit'])->findOrFail($id);
    return view('etat.show_fournisseur', compact('commande'));
}

public function listeFactures()
{
    // On ne récupère que les commandes clients dont le statut est 'livree'
    $factures = \App\Models\commande_clients::with('client')
                ->where('statut', 'livree')
                ->orderBy('updated_at', 'desc')
                ->get();

    return view('etat.factures_clients', compact('factures'));
}

public function showFacture($id)
{
    // On récupère la commande livrée avec ses lignes et produits
    $facture = \App\Models\commande_clients::with(['client', 'lignes.produit'])->findOrFail($id);

    return view('etat.show_facture', compact('facture'));
}

}
