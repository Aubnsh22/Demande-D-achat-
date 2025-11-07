<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Demande;

class Reception extends Model
{
    protected $fillable = [
        'date_reception',
        'quantite_recue',
        'recetion_finale',
        'demande_id',
        'commentaire'
    ];

    public function Demande(){
        return $this->belongsTo(Demande::class,'demande_id');
    }
}
