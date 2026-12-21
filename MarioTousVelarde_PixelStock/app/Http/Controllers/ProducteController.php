<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Http\Request;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();

        return view('productes.index', compact('productes'));
    }

    //Lo importante es que Laravel realiza esta comprobación antes de entrar en el metodo del controlador. Por eso no necesitas escribir ningún if.
    public function perPlataforma(Plataforma $plataforma)
    {
        $productes = Producte::where('plataforma', $plataforma)->orderBy('nom')->get();


        return view('productes.plataforma', compact('productes', 'plataforma'));
    }
    public function perCategoria(Categoria $categoria)
    {
        $productes = Producte::where('categoria_id', $categoria->id)->orderBy('id')->get();


        return view('productes.categoria', compact('productes', 'categoria'));
    }
}
