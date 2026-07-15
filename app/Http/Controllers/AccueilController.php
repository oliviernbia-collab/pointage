<?php

namespace App\Http\Controllers;

use App\Models\Actualite;
use Illuminate\Http\Request;

class AccueilController extends Controller
{
    public function index()
    {
        $actualites = Actualite::with('auteur')->orderByDesc('date_publication')->paginate(6);

        return view('accueil.index', compact('actualites'));
    }
}
