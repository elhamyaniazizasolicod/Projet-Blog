<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SommeController extends Controller
{
    public function calculer($x, $y)
    {
        $resultat = $x + $y;

        return view('somme', [
            'x' => $x,
            'y' => $y,
            'resultat' => $resultat
        ]);
    }
}