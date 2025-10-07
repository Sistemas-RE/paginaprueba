<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Muestra la página de inicio.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return view('inicio');
    }
}
