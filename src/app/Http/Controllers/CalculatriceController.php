<?php

namespace App\Http\Controllers;

use App\Services\CalculatriceService;

class CalculatriceController extends Controller
{
    public function somme($x, $y)
    {
        $calculatrice = new CalculatriceService();

        $resultat = $calculatrice->somme($x, $y);

        return view('calculatrice', compact('x', 'y', 'resultat'));
    }
}