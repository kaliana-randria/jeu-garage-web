<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{

    // public function interventions(Request $request)
    // {
    //     $mois = $request->query('mois'); // format YYYY-MM
    //     $jour = $request->query('jour'); // format YYYY-MM-DD

    //     $query = DB::table('intervention_reparation as ir')
    //         ->join('type_intervention as tii', 'tii.id', '=', 'ir.id_type_intervention')
    //         ->join('reparation as r', 'r.id', '=', 'ir.id_reparation')
    //         ->join('vehicule as v', 'v.id', '=', 'r.id_vehicule')
    //         ->join('tarif_intervention as ti', function ($join) {
    //             $join->on('ti.id_type_vehicule', '=', 'v.id_type_vehicule')
    //                 ->on('ti.id_type_intervention', '=', 'ir.id_type_intervention');
    //         })
    //         ->where('ir.statut', 2)
    //         ->whereNotNull('r.date_fin');

    //     // Filtrer par mois si défini
    //     if ($mois) {
    //         // YYYY-MM
    //         $query->whereRaw("TO_CHAR(r.date_fin, 'YYYY-MM') = ?", [$mois]);
    //     }

    //     // Filtrer par jour si défini
    //     if ($jour) {
    //         // YYYY-MM-DD
    //         $query->whereDate('r.date_fin', $jour);
    //     }

    //     // Regrouper par type d'intervention
    //     $parType = $query
    //         ->groupBy('tii.nom')
    //         ->select(
    //             'tii.nom as intervention',
    //             DB::raw('SUM(ti.prix) as total')
    //         )
    //         ->get();

    //     return response()->json([
    //         'total' => $parType->sum('total'),
    //         'par_type' => $parType
    //     ]);
    // }


    public function interventions(Request $request)
    {
        $mois = $request->query('mois'); 
        $jour = $request->query('jour'); 

      
        $query = DB::table('intervention_reparation as ir')
            ->join('type_intervention as tii', 'tii.id', '=', 'ir.id_type_intervention')
            ->join('reparation as r', 'r.id', '=', 'ir.id_reparation')
            ->join('vehicule as v', 'v.id', '=', 'r.id_vehicule')
            ->join('tarif_intervention as ti', function ($join) {
                $join->on('ti.id_type_vehicule', '=', 'v.id_type_vehicule')
                    ->on('ti.id_type_intervention', '=', 'ir.id_type_intervention');
            })
            ->where('ir.statut', 2)
            ->whereNotNull('r.date_fin');

        
        if ($mois) {
            $query->whereRaw("TO_CHAR(r.date_fin, 'YYYY-MM') = ?", [$mois]);
        }

     
        if ($jour) {
            $query->whereDate('r.date_fin', $jour);
        }

  
        $parType = $query
            ->groupBy('tii.nom')
            ->select(
                'tii.nom as intervention',
                DB::raw('SUM(ti.prix) as total'),
                DB::raw('COUNT(ir.id) as nombre_interventions')
            )
            ->get();

        return response()->json([
            'total_montant' => $parType->sum('total'),                
            'total_interventions' => $parType->sum('nombre_interventions'),
            'par_type' => $parType
        ]);
    }




    public function clients(Request $request)
    {
        $mois = $request->query('mois');
        $intervention = $request->query('intervention');

        $query = DB::table('reparation as r')
            ->join('vehicule as v', 'v.id', '=', 'r.id_vehicule')
            ->join('client as c', 'c.firebase_uid', '=', 'v.id_client') 
            ->join('intervention_reparation as ir', 'ir.id_reparation', '=', 'r.id')
            ->join('type_intervention as ti', 'ti.id', '=', 'ir.id_type_intervention')
            ->where('r.statut', 2)
            ->whereNotNull('r.date_fin');


        if ($mois) {
            $query->whereRaw("TO_CHAR(r.date_fin, 'YYYY-MM') = ?", [$mois]);
        }


        if ($intervention) {
            $query->where('ti.id', $intervention);
        }


        $clients = $query
            ->groupBy('c.id', 'c.login', 'c.email')
            ->select(
                'c.login',
                'c.email',
                DB::raw('COUNT(ir.id) as nombre_interventions')
            )
            ->get();

        return response()->json([
            'total_clients' => $clients->count(),
            'clients' => $clients
        ]);
    }


    public function interventionsTarifs()
    {
        $data = DB::table('tarif_intervention')
            ->join('type_intervention', 'tarif_intervention.id_type_intervention', '=', 'type_intervention.id')
            ->join('type_vehicule', 'tarif_intervention.id_type_vehicule', '=', 'type_vehicule.id')
            ->select(
                'tarif_intervention.id',
                'type_intervention.nom as intervention',
                'type_vehicule.marque',
                'type_vehicule.modele',
                'tarif_intervention.prix'
            )
            ->orderBy('type_intervention.nom')
            ->get();

        return response()->json($data);
    }

    public function tarifs()
    {
        $tarifs = DB::table('tarif_intervention')
            ->join('type_intervention', 'tarif_intervention.id_type_intervention', '=', 'type_intervention.id')
            ->join('type_vehicule', 'tarif_intervention.id_type_vehicule', '=', 'type_vehicule.id')
            ->select(
                'tarif_intervention.id',
                'tarif_intervention.id_type_vehicule',
                'tarif_intervention.id_type_intervention',
                'type_vehicule.marque',
                'type_vehicule.modele',
                'type_intervention.nom as intervention',
                'type_intervention.duree',
                'tarif_intervention.prix'
            )

            ->orderBy('type_vehicule.marque')
            ->get();

        return response()->json($tarifs);
    }




}
