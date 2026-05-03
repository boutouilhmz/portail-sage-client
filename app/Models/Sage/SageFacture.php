<?php

namespace App\Models\Sage;

use Illuminate\Database\Eloquent\Model;

class SageFacture extends Model
{
    protected $connection = 'sage';
    protected $table = 'F_DOCENTETE'; // Table des documents (factures, devis, etc.)
    protected $primaryKey = 'DO_Piece';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'DO_Piece',
        'DO_Type',
        'DO_Date',
        'DO_Tiers',
        'DO_Ref',
        'DO_TotalHT',
        'DO_TotalTTC',
        'DO_NetAPayer',
        'DO_Statut',
    ];

    protected $casts = [
        'DO_Date' => 'datetime',
        'DO_TotalHT' => 'decimal:2',
        'DO_TotalTTC' => 'decimal:2',
        'DO_NetAPayer' => 'decimal:2',
    ];

    /**
     * Relation avec le client
     */
    public function client()
    {
        return $this->belongsTo(SageClient::class, 'DO_Tiers', 'CT_Num');
    }

    /**
     * Relation avec les lignes de facture
     */
    public function lignes()
    {
        return $this->hasMany(SageFactureLigne::class, 'DO_Piece', 'DO_Piece');
    }

    /**
     * Scope pour filtrer uniquement les factures (type 6)
     */
    public function scopeFactures($query)
    {
        return $query->where('DO_Type', 6);
    }

    /**
     * Scope pour filtrer uniquement les devis (type 0)
     */
    public function scopeDevis($query)
    {
        return $query->where('DO_Type', 0);
    }
}
