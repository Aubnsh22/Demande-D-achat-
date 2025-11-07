<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Utilisateur;

class Departement extends Model
{
    protected $fillable = ['name','description'];


    public function Utilisateur(){
        return $this->hasMany(Utilisateur::class,'dep_id');
    }

   

}
