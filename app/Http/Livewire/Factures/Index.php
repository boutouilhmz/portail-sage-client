<?php

namespace App\Http\Livewire\Factures;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Sage\SageFacture;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();
        
        $query = SageFacture::factures()->with('client');

        // Si c'est un client, filtrer par son sage_client_id
        if ($user->isClient() && $user->sage_client_id) {
            $query->where('DO_Tiers', $user->sage_client_id);
        }

        // Recherche
        if ($this->search) {
            $query->where(function($q) {
                $q->where('DO_Piece', 'like', '%' . $this->search . '%')
                  ->orWhere('DO_Ref', 'like', '%' . $this->search . '%');
            });
        }

        $factures = $query->orderBy('DO_Date', 'desc')->paginate($this->perPage);

        return view('livewire.factures.index', [
            'factures' => $factures
        ])->layout('layouts.dashboard');
    }
}
