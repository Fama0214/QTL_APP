<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        return response()->json(Categorie::orderBy('nom')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nom' => 'required|string|unique:categories,nom']);
        return response()->json(Categorie::create($data), 201);
    }
}
