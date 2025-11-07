<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Utilisateur;

class Role extends Model
{
    protected $fillable = ['name','description'];

    public function Utilisateur(){
        return $this->hasMany(Utilisateur::class,'role_id');
    }
}
