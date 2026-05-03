<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sage\SageFacture;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class FactureController extends Controller
{
    #[OA\Get(
        path: "/api/factures",
        summary: "Liste de toutes les factures",
        tags: ["Factures"],
        parameters: [
            new OA\Parameter(
                name: "client_id",
                in: "query",
                required: false,
                description: "Filtrer par numéro de client",
                schema: new OA\Schema(type: "string")
            ),
            new OA\Parameter(
                name: "type",
                in: "query",
                required: false,
                description: "Type de document (0=Devis, 6=Facture)",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Liste des factures",
                content: new OA\JsonContent(
                    type: "array",
                    items: new OA\Items(ref: "#/components/schemas/Facture")
                )
            )
        ]
    )]
    public function index(Request $request)
    {
        try {
            $query = SageFacture::with('client');

            // Filtrer par client si spécifié
            if ($request->has('client_id')) {
                $query->where('DO_Tiers', $request->client_id);
            }

            // Filtrer par type si spécifié
            if ($request->has('type')) {
                $query->where('DO_Type', $request->type);
            } else {
                // Par défaut, uniquement les factures
                $query->factures();
            }

            $factures = $query->orderBy('DO_Date', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $factures
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des factures',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Get(
        path: "/api/factures/{factureId}",
        summary: "Détails d'une facture spécifique",
        tags: ["Factures"],
        parameters: [
            new OA\Parameter(
                name: "factureId",
                in: "path",
                required: true,
                description: "Numéro de la facture",
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Détails de la facture avec lignes",
                content: new OA\JsonContent(ref: "#/components/schemas/FactureDetail")
            ),
            new OA\Response(response: 404, description: "Facture non trouvée")
        ]
    )]
    public function show($factureId)
    {
        try {
            $facture = SageFacture::where('DO_Piece', $factureId)
                ->with(['client', 'lignes.article'])
                ->first();

            if (!$facture) {
                return response()->json([
                    'success' => false,
                    'message' => 'Facture non trouvée'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $facture
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de la facture',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Get(
        path: "/api/clients/{clientId}/factures",
        summary: "Liste des factures d'un client",
        tags: ["Factures"],
        parameters: [
            new OA\Parameter(
                name: "clientId",
                in: "path",
                required: true,
                description: "Numéro du client",
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Liste des factures du client",
                content: new OA\JsonContent(
                    type: "array",
                    items: new OA\Items(ref: "#/components/schemas/Facture")
                )
            )
        ]
    )]
    public function byClient($clientId)
    {
        try {
            $factures = SageFacture::where('DO_Tiers', $clientId)
                ->factures()
                ->with('lignes')
                ->orderBy('DO_Date', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $factures
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des factures',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Get(
        path: "/api/factures/{factureId}/download",
        summary: "Télécharger une facture en PDF",
        tags: ["Factures"],
        parameters: [
            new OA\Parameter(
                name: "factureId",
                in: "path",
                required: true,
                description: "Numéro de la facture",
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "PDF de la facture",
                content: new OA\MediaType(mediaType: "application/pdf")
            ),
            new OA\Response(response: 404, description: "Facture non trouvée")
        ]
    )]
    public function download($factureId)
    {
        try {
            $facture = SageFacture::where('DO_Piece', $factureId)
                ->with(['client', 'lignes.article'])
                ->first();

            if (!$facture) {
                return response()->json([
                    'success' => false,
                    'message' => 'Facture non trouvée'
                ], 404);
            }

            // TODO: Générer le PDF de la facture
            // Pour l'instant, retourner les données JSON
            return response()->json([
                'success' => true,
                'message' => 'Fonctionnalité de téléchargement PDF à implémenter',
                'data' => $facture
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du téléchargement',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

#[OA\Schema(
    schema: "Facture",
    properties: [
        new OA\Property(property: "DO_Piece", type: "string", example: "FA202400001"),
        new OA\Property(property: "DO_Type", type: "integer", example: 6),
        new OA\Property(property: "DO_Date", type: "string", format: "date", example: "2024-01-15"),
        new OA\Property(property: "DO_Ref", type: "string", example: "REF-001"),
        new OA\Property(property: "DO_TotalHT", type: "number", format: "float", example: 1000.00),
        new OA\Property(property: "DO_TotalTTC", type: "number", format: "float", example: 1200.00),
        new OA\Property(property: "DO_NetAPayer", type: "number", format: "float", example: 1200.00),
    ]
)]
class FactureSchema {}

#[OA\Schema(
    schema: "FactureDetail",
    properties: [
        new OA\Property(property: "DO_Piece", type: "string", example: "FA202400001"),
        new OA\Property(property: "DO_Date", type: "string", format: "date", example: "2024-01-15"),
        new OA\Property(property: "DO_TotalTTC", type: "number", format: "float", example: 1200.00),
        new OA\Property(
            property: "client",
            ref: "#/components/schemas/Client"
        ),
        new OA\Property(
            property: "lignes",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/FactureLigne")
        ),
    ]
)]
class FactureDetailSchema {}

#[OA\Schema(
    schema: "FactureLigne",
    properties: [
        new OA\Property(property: "DL_Design", type: "string", example: "Produit ABC"),
        new OA\Property(property: "DL_Qte", type: "number", format: "float", example: 5.00),
        new OA\Property(property: "DL_PrixUnitaire", type: "number", format: "float", example: 200.00),
        new OA\Property(property: "DL_MontantHT", type: "number", format: "float", example: 1000.00),
        new OA\Property(property: "DL_MontantTTC", type: "number", format: "float", example: 1200.00),
    ]
)]
class FactureLigneSchema {}
