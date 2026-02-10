<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FirestoreSyncController extends Controller
{
    /**
     * Synchronisation Firestore → Postgres
     * Firestore est géré par le listener Node.js
     */
    public function sync(Request $request)
    {
        $table  = $request->input('table');
        $action = $request->input('action');
        $data   = $request->input('data');

        // Vérification minimale
        if (!$table || !$action || !$data || !isset($data['id'])) {
            return response()->json(['error' => 'Payload invalide'], 400);
        }

        // Whitelist des tables autorisées
        $allowedTables = [
            'client',
            'type_vehicule',
            'couleur',
            'type_intervention',
            'slot_garage',
            'vehicule',
            'reparation',
            'intervention_reparation',
            'tarif_intervention',
        ];

        if (!in_array($table, $allowedTables, true)) {
            return response()->json(['error' => 'Table interdite'], 403);
        }

        try {
            DB::beginTransaction();

            $id = $data['id']; // string ou int selon table
            $payload = $data;
            unset($payload['id']); // on enlève l'id pour update/create

            switch ($action) {
                case 'create':
                case 'update':
                    DB::table($table)->updateOrInsert(
                        ['id' => $id],
                        $payload
                    );
                    break;

                case 'delete':
                    DB::table($table)->where('id', $id)->delete();
                    break;

                default:
                    DB::rollBack();
                    return response()->json(['error' => 'Action inconnue'], 400);
            }

            DB::commit();

            return response()->json([
                'status' => 'ok',
                'table'  => $table,
                'action' => $action,
                'id'     => $id,
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Firestore sync error', [
                'table'  => $table,
                'action' => $action,
                'data'   => $data,
                'error'  => $e->getMessage(),
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
