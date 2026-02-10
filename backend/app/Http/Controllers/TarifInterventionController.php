<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TarifInterventionController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_type_vehicule' => 'required|exists:type_vehicule,id',
            'id_type_intervention' => 'required|exists:type_intervention,id',
            'prix' => 'required|numeric|min:0',
        ]);

        $id = \Illuminate\Support\Str::uuid()->toString();

        DB::table('tarif_intervention')->insert([
            'id' => $id,
            'id_type_vehicule' => $validated['id_type_vehicule'],
            'id_type_intervention' => $validated['id_type_intervention'],
            'prix' => $validated['prix'],
        ]);

        $tarif = DB::table('tarif_intervention')
            ->join('type_vehicule', 'tarif_intervention.id_type_vehicule', '=', 'type_vehicule.id')
            ->join('type_intervention', 'tarif_intervention.id_type_intervention', '=', 'type_intervention.id')
            ->select(
                'tarif_intervention.id',
                'tarif_intervention.id_type_vehicule',
                'tarif_intervention.id_type_intervention',
                'type_vehicule.marque',
                'type_vehicule.modele',
                'type_intervention.nom as intervention',
                'tarif_intervention.prix'
            )
            ->where('tarif_intervention.id', $id)
            ->first();

        return response()->json($tarif);
    }
}
