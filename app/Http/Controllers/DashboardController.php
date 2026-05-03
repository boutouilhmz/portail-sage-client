<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sage\SageFacture;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $stats = [];
        $recentFactures = collect();

        try {
            if ($user->isClient() && $user->sage_client_id) {
                // Statistiques pour le client
                $stats = [
                    'total_factures' => SageFacture::where('DO_Tiers', $user->sage_client_id)
                        ->factures()
                        ->count(),
                    'total_ht' => SageFacture::where('DO_Tiers', $user->sage_client_id)
                        ->factures()
                        ->sum('DO_TotalHT') ?? 0,
                    'total_ttc' => SageFacture::where('DO_Tiers', $user->sage_client_id)
                        ->factures()
                        ->sum('DO_TotalTTC') ?? 0,
                    'factures_mois' => SageFacture::where('DO_Tiers', $user->sage_client_id)
                        ->factures()
                        ->whereMonth('DO_Date', now()->month)
                        ->whereYear('DO_Date', now()->year)
                        ->count(),
                ];

                // Dernières factures
                $recentFactures = SageFacture::where('DO_Tiers', $user->sage_client_id)
                    ->factures()
                    ->orderBy('DO_Date', 'desc')
                    ->limit(5)
                    ->get();
            } else {
                // Statistiques pour l'admin
                $stats = [
                    'total_factures' => SageFacture::factures()->count(),
                    'total_ht' => SageFacture::factures()->sum('DO_TotalHT') ?? 0,
                    'total_ttc' => SageFacture::factures()->sum('DO_TotalTTC') ?? 0,
                    'factures_mois' => SageFacture::factures()
                        ->whereMonth('DO_Date', now()->month)
                        ->whereYear('DO_Date', now()->year)
                        ->count(),
                ];

                $recentFactures = SageFacture::factures()
                    ->with('client')
                    ->orderBy('DO_Date', 'desc')
                    ->limit(5)
                    ->get();
            }
        } catch (\Exception $e) {
            // Si erreur de connexion Sage, initialiser avec des valeurs par défaut
            $stats = [
                'total_factures' => 0,
                'total_ht' => 0,
                'total_ttc' => 0,
                'factures_mois' => 0,
            ];
        }

        return view('dashboard', compact('stats', 'recentFactures'));
    }
}
