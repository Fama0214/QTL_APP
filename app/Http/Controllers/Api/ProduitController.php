<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProduitController extends Controller
{
    public function index(Request $request)
    {
        $query = Produit::with('categorie');

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                    ->orWhere('designation', 'like', "%{$search}%");
            });
        }

        return response()->json($query->orderBy('designation')->get());
    }

    public function show(Produit $produit)
    {
        return response()->json($produit->load('categorie'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reference' => 'required|string|unique:produits,reference',
            'designation' => 'required|string',
            'categorie_id' => 'required|exists:categories,id',
            'prixAchat' => 'required|numeric|min:0',
            'prixVente' => 'required|numeric|min:0',
            'quantiteStock' => 'required|integer|min:0',
            'seuilAlerte' => 'required|integer|min:0',
            'photo' => 'nullable|image|max:4096',
        ]);

        $photoUrl = $this->storePhotoIfPresent($request);

        $produit = Produit::create([
            'reference' => $data['reference'],
            'designation' => $data['designation'],
            'categorie_id' => $data['categorie_id'],
            'prix_achat' => $data['prixAchat'],
            'prix_vente' => $data['prixVente'],
            'quantite_stock' => $data['quantiteStock'],
            'seuil_alerte' => $data['seuilAlerte'],
            'photo' => $photoUrl,
        ]);

        return response()->json($produit->load('categorie'), 201);
    }

    public function update(Request $request, Produit $produit)
    {
        $data = $request->validate([
            'reference' => 'required|string|unique:produits,reference,' . $produit->id,
            'designation' => 'required|string',
            'categorie_id' => 'required|exists:categories,id',
            'prixAchat' => 'required|numeric|min:0',
            'prixVente' => 'required|numeric|min:0',
            'quantiteStock' => 'required|integer|min:0',
            'seuilAlerte' => 'required|integer|min:0',
            'photo' => 'nullable|image|max:4096',
        ]);

        $updateData = [
            'reference' => $data['reference'],
            'designation' => $data['designation'],
            'categorie_id' => $data['categorie_id'],
            'prix_achat' => $data['prixAchat'],
            'prix_vente' => $data['prixVente'],
            'quantite_stock' => $data['quantiteStock'],
            'seuil_alerte' => $data['seuilAlerte'],
        ];

        $photoUrl = $this->storePhotoIfPresent($request);
        if ($photoUrl) {
            $updateData['photo'] = $photoUrl;
        }

        $produit->update($updateData);

        return response()->json($produit->load('categorie'));
    }

    public function destroy(Produit $produit)
    {
        $produit->delete();
        return response()->json(null, 204);
    }

    /**
     * Envoie la photo (le cas échéant) vers Cloudinary et renvoie son URL
     * complète (https), ou null si aucune photo n'a été envoyée.
     */
    private function storePhotoIfPresent(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        $file = $request->file('photo');

        $response = Http::timeout(30)
            ->attach('file', fopen($file->getRealPath(), 'r'), $file->getClientOriginalName())
            ->post(
                'https://api.cloudinary.com/v1_1/' . env('CLOUDINARY_CLOUD_NAME') . '/image/upload',
                [
                    'upload_preset' => env('CLOUDINARY_UPLOAD_PRESET'),
                    'folder' => 'qtl/produits',
                ]
            );

        if ($response->failed()) {
            abort(502, "Échec de l'envoi de la photo.");
        }

        return $response->json('secure_url');
    }
}
