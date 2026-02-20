<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Fournisseur;
use App\Models\Client;
use App\Models\commande_clients; // Import du modèle de commande client
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // --- STATISTIQUES PRODUITS & STOCKS ---
        $totalProduits = Produit::count();
        $totalFournisseurs = Fournisseur::count();
        $stockTotal = Produit::sum('stock_actuel');
        $produitsEpuises = Produit::where('stock_actuel', 0)->count();

        // --- NOUVELLES STATISTIQUES CLIENTS & VENTES ---
        $totalClients = Client::count();
        $chiffreAffaires = commande_clients::sum('montant_total');
        $commandesEnAttente = commande_clients::where('statut', 'validee')->count();

        // --- DONNÉES POUR GRAPHES (Produits & Fournisseurs) ---
        $fournisseurs = Fournisseur::withCount('produits')->get();
        $labelsFournisseurs = $fournisseurs->pluck('nom');
        $dataFournisseurs = $fournisseurs->pluck('produits_count');

        $produits = Produit::all();
        $labelsProduits = $produits->pluck('libelle');
        $dataStocks = $produits->pluck('stock_actuel');

        // On renvoie tout à la vue
        return view('dashboard', compact(
            'totalProduits',
            'totalFournisseurs',
            'stockTotal',
            'produitsEpuises',
            'totalClients',
            'chiffreAffaires',
            'commandesEnAttente',
            'labelsFournisseurs',
            'dataFournisseurs',
            'labelsProduits',
            'dataStocks'
        ));
    }
}
