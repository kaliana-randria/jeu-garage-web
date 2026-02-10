<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class TypeInterventionController extends Controller
{
    public function index()
    {
        return DB::table('type_intervention')
            ->select('id', 'nom')
            ->orderBy('nom')
            ->get();
    }

    
}
