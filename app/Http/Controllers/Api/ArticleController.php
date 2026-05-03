<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sage\SageArticle;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ArticleController extends Controller
{
    #[OA\Get(
        path: "/api/articles",
        summary: "Liste de tous les articles/produits",
        tags: ["Articles"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "search",
                in: "query",
                required: false,
                description: "Rechercher par référence ou désignation",
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Liste des articles",
                content: new OA\JsonContent(
                    type: "array",
                    items: new OA\Items(ref: "#/components/schemas/Article")
                )
            )
        ]
    )]
    public function index(Request $request)
    {
        try {
            $query = SageArticle::select([
                'AR_Ref',
                'AR_Design',
                'AR_PrixVen',
                'AR_PrixTTC',
                'AR_UniteVen',
            ]);

            // Recherche si paramètre fourni
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('AR_Ref', 'LIKE', "%{$search}%")
                      ->orWhere('AR_Design', 'LIKE', "%{$search}%");
                });
            }

            $articles = $query->orderBy('AR_Design')->get();

            return response()->json([
                'success' => true,
                'data' => $articles
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des articles',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    #[OA\Get(
        path: "/api/articles/{articleRef}",
        summary: "Détails d'un article spécifique",
        tags: ["Articles"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "articleRef",
                in: "path",
                required: true,
                description: "Référence de l'article",
                schema: new OA\Schema(type: "string")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Détails de l'article",
                content: new OA\JsonContent(ref: "#/components/schemas/Article")
            ),
            new OA\Response(response: 404, description: "Article non trouvé")
        ]
    )]
    public function show($articleRef)
    {
        try {
            $article = SageArticle::where('AR_Ref', $articleRef)->first();

            if (!$article) {
                return response()->json([
                    'success' => false,
                    'message' => 'Article non trouvé'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $article
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération de l\'article',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}

#[OA\Schema(
    schema: "Article",
    properties: [
        new OA\Property(property: "AR_Ref", type: "string", example: "ART001"),
        new OA\Property(property: "AR_Design", type: "string", example: "Ordinateur Portable"),
        new OA\Property(property: "AR_PrixVen", type: "number", format: "float", example: 999.99),
        new OA\Property(property: "AR_PrixTTC", type: "number", format: "float", example: 1199.99),
        new OA\Property(property: "AR_UniteVen", type: "string", example: "U"),
    ]
)]
class ArticleSchema {}
