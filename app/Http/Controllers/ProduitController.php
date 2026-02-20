<?php
namespace App\Http\Controllers;

use App\Models\Produit;      // ← c’est obligatoire
use App\Models\Fournisseur;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    /**
     * Afficher la liste des produits + le formulaire d'ajout
     */
    public function index()
    {
        // Récupère les produits avec leur fournisseur, triés du plus récent au plus ancien
        $produits = Produit::with('fournisseur')->latest()->paginate(10);

        // Liste des fournisseurs actifs pour le menu déroulant
        $fournisseurs = Fournisseur::where('actif', true)->get();

        return view('produits.index', compact('produits', 'fournisseurs'));
    }

    /**
     * Enregistrer un nouveau produit
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'libelle'             => 'required|string|max:255',
            'fournisseur_id'      => 'required|exists:fournisseurs,id',
            'prix_unitaire_achat' => 'required|numeric|min:0',
            'quantite_initiale'   => 'required|numeric|min:0',
            'unite'               => 'required|string|max:255',
        ]);

        // Le stock actuel commence avec la quantité initiale
        $validated['stock_actuel'] = $validated['quantite_initiale'];

        Produit::create($validated);

        return redirect()->route('produits.index')
                         ->with('success', 'Produit ajouté avec succès !');
    }

    /**
 * Afficher le formulaire d'édition
 */
public function edit(Produit $produit)
{
    $fournisseurs = Fournisseur::where('actif', true)->get();
    return view('produits.edit', compact('produit', 'fournisseurs'));
}

/**
 * Mettre à jour un produit
 */
public function update(Request $request, Produit $produit)
{
    $validated = $request->validate([
        'libelle'             => 'required|string|max:255',
        'fournisseur_id'      => 'required|exists:fournisseurs,id',
        'prix_unitaire_achat' => 'required|numeric|min:0',
        'quantite_initiale'   => 'required|numeric|min:0',
        'unite'               => 'required|string|max:255',
    ]);

    // Mettre à jour stock_actuel si nécessaire
    // Ici on peut garder la même logique ou recalculer
    $validated['stock_actuel'] = $validated['quantite_initiale'];

    $produit->update($validated);

    return redirect()->route('produits.index')->with('success', 'Produit mis à jour !');
}

/**
 * Supprimer un produit
 */
public function destroy(Produit $produit)
{
    $produit->delete();

    return redirect()->route('produits.index')->with('success', 'Produit supprimé !');
}

}
