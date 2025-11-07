<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Utilisateur;
use App\Models\Validation;
use App\Models\Reception;
use App\Models\Cloture;
use App\Models\DemandeServiceAchat;

class Demande extends Model
{
    protected $fillable = ['description_besoins','titre','statut'];

    public function Utilisateur(){
        return $this->belongsTo(Utilisateur::class,'user_id');
    }

    // Alias for easier access
    public function user(){
        return $this->belongsTo(Utilisateur::class,'user_id');
    }

    public function Validation(){
        return $this->hasMany(Validation::class,'demande_id');
    }

    public function Reception(){
        return $this->hasOne(Reception::class,'demande_id');
    }
    public function Cloture(){
        return $this->hasOne(Cloture::class,'demande_id');
    }

    public function DemandeServiceAchat(){
        return $this->hasOne(DemandeServiceAchat::class,'demande_id');
    }
}
