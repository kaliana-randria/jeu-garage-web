<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    public function index()
    {
        try {

            $clients = DB::table('client')
                ->leftJoin('vehicule', 'client.firebase_uid', '=', 'vehicule.id_client')
                ->leftJoin('reparation', 'vehicule.id', '=', 'reparation.id_vehicule')
                ->select(
                    'client.id as client_id',
                    'client.login',
                    'client.email',
                    'vehicule.immatriculation',
                    'reparation.id as reparation_id',
                    'reparation.statut',
                    'reparation.date_debut',
                    'reparation.date_fin'
                )
                ->orderBy('client.login')
                ->orderBy('reparation.date_debut', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'clients' => $clients
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur lors de la récupération des clients',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function historiquePublic($clientId)
    {
        try {
            $reparations = DB::table('reparation')
                ->join('vehicule', 'reparation.id_vehicule', '=', 'vehicule.id')
                ->join('client', 'vehicule.id_client', '=', 'client.firebase_uid') 
                ->leftJoin('facture', 'reparation.id', '=', 'facture.id_reparation')
                ->where('client.id', $clientId) 
                ->select(
                    'reparation.id',
                    'reparation.statut',
                    'reparation.date_debut',
                    'reparation.date_fin',
                    'vehicule.immatriculation',
                    'facture.montant',
                    'facture.statut as facture_statut'
                )
                ->orderBy('reparation.date_debut', 'desc')
                ->get();

            if ($reparations->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'reparations' => [],
                    'message' => 'Aucune réparation trouvée pour ce client'
                ]);
            }

            return response()->json([
                'success' => true,
                'reparations' => $reparations
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur serveur lors de la récupération de l\'historique',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}