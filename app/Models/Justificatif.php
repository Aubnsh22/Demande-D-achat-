<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\DemandeServiceAchat;

class Justificatif extends Model
{
    use HasFactory;

    protected $fillable = ['demande_service_achat_id','fichier'];

     public function demandeServiceAchat()
    {
        return $this->belongsTo(DemandeServiceAchat::class);
    }
}
