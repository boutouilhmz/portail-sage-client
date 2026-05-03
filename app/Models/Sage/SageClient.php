<?php

namespace App\Models\Sage;

use Illuminate\Database\Eloquent\Model;

class SageClient extends Model
{
    protected $connection = 'sage';
    protected $table = 'F_COMPTET'; // Table des clients Sage
    protected $primaryKey = 'CT_Num';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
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
        'CT_Telecopie',
    ];

    /**
     * Relation avec les factures
     */
    public function factures()
    {
        return $this->hasMany(SageFacture::class, 'DO_Tiers', 'CT_Num');
    }

    /**
     * Relation avec les contacts
     */
    public function contacts()
    {
        return $this->hasMany(SageContact::class, 'CO_Tiers', 'CT_Num');
    }
}
