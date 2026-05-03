<?php

namespace App\Models\Sage;

use Illuminate\Database\Eloquent\Model;

class SageFactureLigne extends Model
{
    protected $connection = 'sage';
    protected $table = 'F_DOCLIGNE'; // Table des lignes de documents
    protected $primaryKey = 'DL_No';
    public $timestamps = false;

    protected $fillable = [
        'DO_Piece',
        'DL_Design',
        'DL_Qte',
        'DL_PrixUnitaire',
        'DL_PUTTC',
        'DL_MontantHT',
        'DL_MontantTTC',
        'AR_Ref',
    ];

    protected $casts = [
        'DL_Qte' => 'decimal:2',
        'DL_PrixUnitaire' => 'decimal:2',
        'DL_PUTTC' => 'decimal:2',
        'DL_MontantHT' => 'decimal:2',
        'DL_MontantTTC' => 'decimal:2',
    ];

    /**
     * Relation avec la facture
     */
    public function facture()
    {
        return $this->belongsTo(SageFacture::class, 'DO_Piece', 'DO_Piece');
    }

    /**
     * Relation avec l'article
     */
    public function article()
    {
        return $this->belongsTo(SageArticle::class, 'AR_Ref', 'AR_Ref');
    }
}
