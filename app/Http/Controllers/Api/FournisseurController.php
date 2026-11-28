<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Fournisseur;
use Illuminate\Http\Request;

class FournisseurController extends Controller
{
    public function index()
    {
        return response()->json(Fournisseur::orderBy('nom')->get());
    }

    public function show(Fournisseur $fournisseur)
    {
        return response()->json($fournisseur);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string',
            'contact' => 'required|string',
            'adresse' => 'required|string',
        ]);

        return response()->json(Fournisseur::create($data), 201);
    }

    public function update(Request $request, Fournisseur $fournisseur)
    {
        $data = $request->validate([
            'nom' => 'required|string',
            'contact' => 'required|string',
            'adresse' => 'required|string',
        ]);

        $fournisseur->update($data);

        return response()->json($fournisseur);
    }
}
