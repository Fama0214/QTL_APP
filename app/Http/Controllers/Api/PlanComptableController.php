<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CompteComptable;

class PlanComptableController extends Controller
{
    public function index()
    {
        return response()->json(CompteComptable::orderBy('code')->get());
    }
}
