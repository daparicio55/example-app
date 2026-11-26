<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\Libro;

class PrestamoController extends Controller
{
    public function index()
    {
        return view('prestamos.index');
    }

    public function create()
    {
        $libros = Libro::with(['autore', 'categoria'])->get();
        $clientes = Cliente::get();
        return view('prestamos.create',compact('clientes','libros'));
    }
    
    public function store(Request $request)
    {
        //
    }
    
    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
