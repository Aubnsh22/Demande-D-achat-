<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Utilisateur;
use App\Models\Demande;

class Validation extends Model
{
   protected $fillable = ['commentaire'];


   public function Utilisateur(){
    return $this->belongsTo(Utilisateur::class,'usr_id');
   }
   public function Demande(){
    return $this->belongsTo(Demande::class,'demande_id');
   }

}
