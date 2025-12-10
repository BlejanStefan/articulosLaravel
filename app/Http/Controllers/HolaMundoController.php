<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HolaMundoController extends Controller
{
    //
    public function hola() {
        return "Hola, mundo";
    }
    public function show($nombre){
        return view('hola', ['nombre' => $nombre]);
    }

}
