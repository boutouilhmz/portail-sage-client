<?php

namespace App\Models\Sage;

use Illuminate\Database\Eloquent\Model;

class SageArticle extends Model
{
    protected $connection = 'sage';
    protected $table = 'F_ARTICLE'; // Table des articles
    protected $primaryKey = 'AR_Ref';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'AR_Ref',
        'AR_Design',
        'AR_PrixVen',
        'AR_PrixTTC',
        'AR_UniteVen',
    ];

    protected $casts = [
        'AR_PrixVen' => 'decimal:2',
        'AR_PrixTTC' => 'decimal:2',
    ];
}
