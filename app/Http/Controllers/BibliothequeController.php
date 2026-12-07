<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BibliothequeController extends Controller
{
    //afficher la liste des livres disponibles dans la bibliothèque
    public function index()
    {
        return view('acceuil'); 
    }
}