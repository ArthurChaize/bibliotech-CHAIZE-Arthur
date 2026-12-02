<?php

namespace App\Http\Controllers;

use App\Models\Categorie;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Categorie::actives()
            ->withCount('livres')
            ->get();

        return view('categories.index', compact('categories'));
    }
}

