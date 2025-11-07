<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;

class ComptesController extends Controller
{
    public function AffichageComptes(Request $request)
    {
        $query = Utilisateur::query();

        if ($request->has('search') && $request->search !== '') {
    $search = $request->search;
    $query->where(function ($q) use ($search) {
        $q->where('nom', 'LIKE', "%{$search}%")
          ->orWhere('prenom', 'LIKE', "%{$search}%")
          ->orWhereRaw("CONCAT(nom, ' ', prenom) LIKE ?", ["%{$search}%"])
          ->orWhereRaw("CONCAT(prenom, ' ', nom) LIKE ?", ["%{$search}%"]);
    });
}

        $users = $query->paginate(12);
        return view('admin.comptes_fixed', compact('users'));
    }

    public function ActivatedDesactivated(Request $request){
        $user = Utilisateur::find($request->id);
        
        if($user->account == 1){
            $user->account =0;
            $user->save();
            
        }
        else{
            $user->account = 1;
            $user->save();
        }
        return redirect()->back();

    }
}
