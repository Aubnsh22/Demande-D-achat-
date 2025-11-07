<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DemandeServiceAchat;

class Fournisseur extends Model
{
    //
    protected $fillable = ['nom','adresse','tele','email'];

    public function DemandeServiceAchat(){
        return $this->hasMany(DemandeServiceAchat::class,'Fournisseur_id');

    }

}

