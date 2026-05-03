<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use OpenApi\Attributes as OA;

class AuthController extends Controller
{
    #[OA\Post(
        path: "/api/login",
        summary: "Connexion utilisateur",
        tags: ["Authentication"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["email", "password"],
                properties: [
                    new OA\Property(property: "email", type: "string", example: "client@test.com"),
                    new OA\Property(property: "password", type: "string", example: "client123"),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Connexion réussie",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(property: "token", type: "string", example: "1|abc123..."),
                        new OA\Property(property: "user", ref: "#/components/schemas/User"),
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Identifiants incorrects")
        ]
    )]
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Email ou mot de passe incorrect'
            ], 401);
        }

        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Votre compte est désactivé'
            ], 403);
        }

        // Créer un token (Laravel Sanctum)
        $token = $user->createToken('auth-token')->plainTextToken;

        // Charger les données Sage si c'est un client
        $userData = $user->toArray();
        if ($user->isClient() && $user->sage_client_id) {
            $userData['sage_client'] = $user->sageClient;
        }

        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => $userData
        ]);
    }

    #[OA\Post(
        path: "/api/logout",
        summary: "Déconnexion utilisateur",
        tags: ["Authentication"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Déconnexion réussie",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "success", type: "boolean", example: true),
                        new OA\Property(property: "message", type: "string", example: "Déconnexion réussie"),
                    ]
                )
            )
        ]
    )]
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie'
        ]);
    }

    #[OA\Get(
        path: "/api/me",
        summary: "Informations utilisateur connecté",
        tags: ["Authentication"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Informations utilisateur",
                content: new OA\JsonContent(ref: "#/components/schemas/User")
            )
        ]
    )]
    public function me(Request $request)
    {
        $user = $request->user();
        
        $userData = $user->toArray();
        if ($user->isClient() && $user->sage_client_id) {
            $userData['sage_client'] = $user->sageClient;
        }

        return response()->json([
            'success' => true,
            'data' => $userData
        ]);
    }
}

#[OA\Schema(
    schema: "User",
    properties: [
        new OA\Property(property: "id", type: "integer", example: 1),
        new OA\Property(property: "name", type: "string", example: "Client Test"),
        new OA\Property(property: "email", type: "string", example: "client@test.com"),
        new OA\Property(property: "role", type: "string", example: "client"),
        new OA\Property(property: "sage_client_id", type: "string", example: "C00001"),
        new OA\Property(property: "is_active", type: "boolean", example: true),
    ]
)]
class UserSchema {}

#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT"
)]
class SecurityScheme {}
