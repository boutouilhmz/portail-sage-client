<?php

namespace App\Models\Sage;

use Illuminate\Database\Eloquent\Model;

class SageContact extends Model
{
    protected $connection = 'sage';
    protected $table = 'F_CONTACT'; // Table des contacts
    protected $primaryKey = 'CO_No';
    public $timestamps = false;

    protected $fillable = [
        'CO_No',
        'CO_Tiers',
        'CO_Nom',
        'CO_Prenom',
        'CO_Fonction',
        'CO_Service',
        'CO_TelDirect',
        'CO_TelPortable',
        'CO_EMail',
    ];

    /**
     * Relation avec le client
     */
    public function client()
    {
        return $this->belongsTo(SageClient::class, 'CO_Tiers', 'CT_Num');
    }
}
