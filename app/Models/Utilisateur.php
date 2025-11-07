<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Departement;
use App\Models\Role;
use App\Models\Validation;
use App\Models\Demande;

class Utilisateur extends Authenticatable
{
    //
    protected $table='utilisateurs';
    protected $fillable = ['nom','prenom','email','password','telephone','adresse','profile_photo'];

    //relation d'utilisateur avec departement
    public function Departement(){
        return $this->belongsTo(Departement::class,'dep_id');
    }

    public function Role(){
        return $this->belongsTo(Role::class,'role_id');
    }



    public function Validation(){
        return $this->hasMany(Validation::class,'user_id');
    }

    public function Demande(){
        return $this->hasMany(Demande::class,'user_id');
    }

    


}
