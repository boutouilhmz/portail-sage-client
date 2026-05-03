<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Sage\SageFacture;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    public $stats = [];
    public $recentFactures = [];

    public function mount()
    {
        $user = auth()->user();
        
        if ($user->isClient() && $user->sage_client_id) {
            // Statistiques pour le client
            $this->stats = [
                'total_factures' => SageFacture::where('DO_Tiers', $user->sage_client_id)
                    ->factures()
                    ->count(),
                'total_ht' => SageFacture::where('DO_Tiers', $user->sage_client_id)
                    ->factures()
                    ->sum('DO_TotalHT'),
                'total_ttc' => SageFacture::where('DO_Tiers', $user->sage_client_id)
                    ->factures()
                    ->sum('DO_TotalTTC'),
                'factures_mois' => SageFacture::where('DO_Tiers', $user->sage_client_id)
                    ->factures()
                    ->whereMonth('DO_Date', now()->month)
                    ->whereYear('DO_Date', now()->year)
                    ->count(),
            ];

            // Dernières factures
            $this->recentFactures = SageFacture::where('DO_Tiers', $user->sage_client_id)
                ->factures()
                ->orderBy('DO_Date', 'desc')
                ->limit(5)
                ->get();
        } else {
            // Statistiques pour l'admin
            $this->stats = [
                'total_factures' => SageFacture::factures()->count(),
                'total_ht' => SageFacture::factures()->sum('DO_TotalHT'),
                'total_ttc' => SageFacture::factures()->sum('DO_TotalTTC'),
                'factures_mois' => SageFacture::factures()
                    ->whereMonth('DO_Date', now()->month)
                    ->whereYear('DO_Date', now()->year)
                    ->count(),
            ];

            $this->recentFactures = SageFacture::factures()
                ->with('client')
                ->orderBy('DO_Date', 'desc')
                ->limit(5)
                ->get();
        }
    }

    public function render()
    {
        return view('livewire.dashboard')->layout('layouts.dashboard');
    }
}
