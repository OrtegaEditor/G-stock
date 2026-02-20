<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CommandeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ici sont définies les routes de ton application.
|
*/

// Page d'accueil publique
Route::get('/', function () {
    return view('welcome');
});

// Routes protégées par authentification (Breeze)
Route::middleware(['auth', 'verified'])->group(function () {

    // --- DASHBOARD ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- PROFIL UTILISATEUR ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- PRODUITS (Correction : Utilisation de resource pour inclure produits.edit) ---
    Route::resource('produits', ProduitController::class);

    // --- FOURNISSEURS ---
    Route::resource('fournisseurs', FournisseurController::class);

    // --- CLIENTS ---
    Route::resource('clients', ClientController::class);

    // --- GESTION DES COMMANDES (CRÉATION) ---
    Route::get('/commandes/create', [CommandeController::class, 'create'])->name('commandes.create');
    Route::post('/commandes', [CommandeController::class, 'store'])->name('commandes.store');

    // Gestion dynamique des lignes en session
    Route::post('/commandes/add-line', [CommandeController::class, 'addLine'])->name('commandes.add_line');
    Route::delete('/commandes/remove-line/{index}', [CommandeController::class, 'removeLine'])->name('commandes.remove_line');

    // --- ÉTATS & DOCUMENTS ---
    // Listes des bons
    Route::get('/etat/bon-commande', [CommandeController::class, 'bonCommande'])->name('etat.bon_commande');
    Route::get('/etat/bon-livraison', [CommandeController::class, 'bonLivraison'])->name('etat.bon_livraison');

    // Consultation des détails (Détails)
    Route::get('/etat/bon-livraison/{id}', [CommandeController::class, 'showClient'])->name('commandes.show_client');
    Route::get('/etat/bon-commande/{id}', [CommandeController::class, 'showFournisseur'])->name('commandes.show_fournisseur');

    // Impressions PDF
    Route::get('/etat/bon-livraison/{id}/pdf', [CommandeController::class, 'imprimerLivraison'])->name('commandes.pdf_client');
    Route::get('/etat/bon-commande/{id}/pdf', [CommandeController::class, 'imprimerCommande'])->name('commandes.pdf_fournisseur');

    // --- ACTIONS DE STATUT ---
    Route::patch('/commandes-clients/{id}/livrer', [CommandeController::class, 'livrerClient'])->name('commandes.livrer');
    Route::patch('/commandes-fournisseurs/{id}/terminer', [CommandeController::class, 'terminerFournisseur'])->name('commandes.terminer');


        // Détails (Vue HTML)
    Route::get('/etat/bon-commande/{id}', [CommandeController::class, 'showFournisseur'])->name('commandes.show_fournisseur');

    // Téléchargement PDF
    Route::get('/etat/bon-commande/{id}/pdf', [CommandeController::class, 'imprimerCommande'])->name('commandes.pdf_fournisseur');

    Route::get('/etat/factures-clients', [CommandeController::class, 'listeFactures'])->name('etat.factures_clients');

    Route::get('/etat/facture/{id}', [CommandeController::class, 'showFacture'])->name('commandes.show_facture');
});

require __DIR__.'/auth.php';