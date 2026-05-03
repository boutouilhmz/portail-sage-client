<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sage\SageClient;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Portail Client Sage API",
    description: "API pour accéder aux données Sage 100 (Read-Only)"
)]
#[OA\Server(url: "http://localhost:8000", description: "Local server")]
class ClientController extends Controller
{
    #[OA\Get(
        path: "/api/clients",
        summary: "Liste de tous les clients",
        tags: ["Clients"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Liste des clients récupérée avec succès",
                content: new OA\JsonContent(
                    type: "array",
                    items: new OA\Items(ref: "#/components/schemas/Client")
                )
            )
        ]
    )]
    public function index()
    {
        try {
            $clients = SageClient::select([
                'CT_Num',
                'CT_Intitule',
                'CT_Adresse',
                'CT_Complement',
                'CT_CodePostal',
                'CT_Ville',
                'CT_Pays',
                'CT_Contact',
                'CT_Email',
                'CT_Telephone',
            ])->get();

            return response()->json([
                'success' => true,
                'data' => $clients
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des clients',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Get(
        path: "/api/clients/{clientId}",
        summary: "Détails d'un client spécifique",
        tags: ["Clients"],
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
                description: "Détails du client",
                content: new OA\JsonContent(ref: "#/components/schemas/Client")
            ),
            new OA\Response(response: 404, description: "Client non trouvé")
        ]
    )]
    public function show($clientId)
    {
        try {
            $client = SageClient::where('CT_Num', $clientId)
                ->with(['contacts', 'factures' => function($query) {
                    $query->factures()->orderBy('DO_Date', 'desc');
                }])
                ->first();

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client non trouvé'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $client
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du client',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Get(
        path: "/api/clients/{clientId}/contacts",
        summary: "Liste des contacts d'un client",
        tags: ["Clients"],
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
                description: "Liste des contacts",
                content: new OA\JsonContent(
                    type: "array",
                    items: new OA\Items(ref: "#/components/schemas/Contact")
                )
            )
        ]
    )]
    public function contacts($clientId)
    {
        try {
            $client = SageClient::where('CT_Num', $clientId)->first();

            if (!$client) {
                return response()->json([
                    'success' => false,
                    'message' => 'Client non trouvé'
                ], 404);
            }

            $contacts = $client->contacts;

            return response()->json([
                'success' => true,
                'data' => $contacts
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des contacts',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

#[OA\Schema(
    schema: "Client",
    properties: [
        new OA\Property(property: "CT_Num", type: "string", example: "C00001"),
        new OA\Property(property: "CT_Intitule", type: "string", example: "Société ABC"),
        new OA\Property(property: "CT_Adresse", type: "string", example: "123 Rue Example"),
        new OA\Property(property: "CT_CodePostal", type: "string", example: "75001"),
        new OA\Property(property: "CT_Ville", type: "string", example: "Paris"),
        new OA\Property(property: "CT_Email", type: "string", example: "contact@abc.com"),
        new OA\Property(property: "CT_Telephone", type: "string", example: "0123456789"),
    ]
)]
class ClientSchema {}

#[OA\Schema(
    schema: "Contact",
    properties: [
        new OA\Property(property: "CO_No", type: "integer", example: 1),
        new OA\Property(property: "CO_Nom", type: "string", example: "Dupont"),
        new OA\Property(property: "CO_Prenom", type: "string", example: "Jean"),
        new OA\Property(property: "CO_Fonction", type: "string", example: "Directeur"),
        new OA\Property(property: "CO_EMail", type: "string", example: "jean.dupont@abc.com"),
        new OA\Property(property: "CO_TelDirect", type: "string", example: "0123456789"),
    ]
)]
class ContactSchema {}
