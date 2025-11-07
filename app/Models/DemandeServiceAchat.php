<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Demande;
use App\Models\Fournisseur;


class DemandeServiceAchat extends Model
{
    protected $fillable =['nom_fournisseur','nom_produit','quantite'];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'date_livraison' => 'date',
    ];

    public function Demande(){
        return $this->belongsTo(Demande::class,'demande_id');

    }
    public function Fournisseur(){
        return $this->belongsTo(Fournisseur::class,'fournisseur_id');
    }
    public function justificatifs()
{
    return $this->hasMany(Justificatif::class);
}

}
