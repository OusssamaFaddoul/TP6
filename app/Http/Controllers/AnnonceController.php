<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use Illuminate\Http\Request;

class AnnonceController extends Controller
{
    public function index()
    {
        $annonces = Annonce::all();
        return view('annonce.index', compact('annonces'));
    }

    public function create()
    {
        return view('annonce.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
            $data['photo'] = $path;
        }

        Annonce::create($data);

        return redirect()->route('annonces.index')
            ->with('success', 'Annonce ajoutée avec succès');
    }

    public function show(Annonce $annonce)
    {
        return view('annonce.show', compact('annonce'));
    }

    public function edit(Annonce $annonce)
    {
        return view('annonce.edit', compact('annonce'));
    }

    public function update(Request $request, Annonce $annonce)
    {
        $data = $request->all();

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
            $data['photo'] = $path;
        }

        $annonce->update($data);

        return redirect()->route('annonces.index')
            ->with('success', 'Annonce modifiée avec succès');
    }

    public function destroy(Annonce $annonce)
    {
        $annonce->delete();
        return redirect()->route('annonces.index')
            ->with('success', 'Annonce supprimée');
    }
    public function dashboard()
    {
        $stats = [
            'total'          => Annonce::count(),
            'prix_total'     => Annonce::sum('prix'),
            'prix_moyen'     => Annonce::avg('prix'),
            'surface_total'  => Annonce::sum('superficie'),
        ];

        return view('annonce.dashboard', compact('stats'));
    }
}
