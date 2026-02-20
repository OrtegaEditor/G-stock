<?php

namespace App\Http\Controllers;

use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function index()
    {
        $fournisseurs = Fournisseur::all();
        return view('fournisseurs.index', compact('fournisseurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'email' => 'nullable|email',
            'telephone' => 'nullable',
            'adresse' => 'nullable',
            'ville' => 'nullable',
            'actif' => 'required|boolean'
        ]);

        Fournisseur::create($request->except('_token'));

        return redirect()->back()->with('success', 'Fournisseur ajouté avec succès !');
    }

    public function edit($id)
    {
        $fournisseur = Fournisseur::findOrFail($id);
        return view('fournisseurs.edit', compact('fournisseur'));
    }
    public function destroy($id)
    {
        Fournisseur::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Fournisseur supprimé');
    }

    public function update(Request $request, Fournisseur $fournisseur){
    $request->validate([
        'nom' => 'required',
        'email' => 'nullable|email',
        'telephone' => 'nullable',
        'adresse' => 'nullable',
        'ville' => 'nullable',
        'actif' => 'required|boolean',
    ]);

    $fournisseur->update($request->except('_token', '_method'));

    return redirect()->route('fournisseurs.index')
        ->with('success', 'Fournisseur modifié avec succès');
}


}
