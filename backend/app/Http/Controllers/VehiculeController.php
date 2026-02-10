<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VehiculeController extends Controller
{
    public function index()
    {
        
        $vehicules = DB::table('type_vehicule')
            ->select('id', 'marque', 'modele')
            ->orderBy('marque')
            ->get();

        return response()->json($vehicules);
    }
}
