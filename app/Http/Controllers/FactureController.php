<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sage\SageFacture;

class FactureController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        try {
            $query = SageFacture::factures()->with('client');

            // Si client, filtrer par son sage_client_id
            if ($user->isClient() && $user->sage_client_id) {
                $query->where('DO_Tiers', $user->sage_client_id);
            }

            // Recherche
            if ($request->search) {
                $query->where(function($q) use ($request) {
                    $q->where('DO_Piece', 'like', '%' . $request->search . '%')
                      ->orWhere('DO_Ref', 'like', '%' . $request->search . '%');
                });
            }

            $factures = $query->orderBy('DO_Date', 'desc')->paginate(15);
        } catch (\Exception $e) {
            $factures = collect()->paginate(15);
        }

        return view('factures.index', compact('factures'));
    }

    public function show($id)
    {
        try {
            $facture = SageFacture::where('DO_Piece', $id)
                ->with(['client', 'lignes.article'])
                ->firstOrFail();

            return view('factures.show', compact('facture'));
        } catch (\Exception $e) {
            return redirect()->route('factures.index')->with('error', 'Facture non trouvée');
        }
    }
}
