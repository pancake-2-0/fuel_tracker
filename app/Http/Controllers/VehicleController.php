<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function create()
    {
        return view('vehicles.create');
    }

    public function store(Request $request)
    {
        // 1. Prende i dati e li salva nel database
        Vehicle::create([
            'brand' => $request->brand,
            'model' => $request->model,
            'plate' => $request->plate,
        ]);

        // 2. Reindirizza alla homepage
        return redirect()->route('homepage')->with('success', 'Veicolo salvato con successo!');
    }
    public function index()
    {
        // Prendiamo tutti i veicoli dal database
        $vehicles = Vehicle::all();

        // Passiamoli alla vista
        return view('vehicles.index', compact('vehicles'));
    }
}
