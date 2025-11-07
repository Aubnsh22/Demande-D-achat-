<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Demande;

class Cloture extends Model
{
    protected $fillable = [
        'date_cloture',
        'commentaire',
        'demande_id',
        'cloture_pdf',
        'rapport_pdf_path'
    ];

    protected $casts = [
        'date_cloture' => 'datetime',
        'cloture_pdf' => 'array'
    ];

    public function Demande(){
        return $this->belongsTo(Demande::class,'demande_id');
    }
}
