<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Departement;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class SignUpController extends Controller
{
    public function CreerUnCompte(){
        $roles=Role::all();
        $departements=Departement::all();
        return view('admin.signup',compact('roles','departements'));
    }
   public function CreationCompte1(Request $request)
{
    // Validation des données
    $request->validate([
        'nom' => 'required|string|min:2|max:50|regex:/^[a-zA-ZÀ-ÿ\s]+$/',
        'prenom' => 'required|string|min:2|max:50|regex:/^[a-zA-ZÀ-ÿ\s]+$/',
        'email' => 'required|email|unique:utilisateurs,email|max:255',
        'telephone' => [
            'required',
            'string',
            'unique:utilisateurs,telephone',
            'regex:/^(\+212|0)[5-7][0-9]{8}$/' // Format marocain
        ],
        'password' => [
            'required',
            'string',
            'min:8',
            'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/'
        ],
        'adresse' => 'required|string|min:10|max:255',
        'role_id' => 'required|exists:roles,id',
        'departement_id' => 'nullable|exists:departements,id'
    ], [
        // Messages d'erreur personnalisés
        'nom.required' => 'Le nom est obligatoire.',
        'nom.regex' => 'Le nom ne doit contenir que des lettres et des espaces.',
        'prenom.required' => 'Le prénom est obligatoire.',
        'prenom.regex' => 'Le prénom ne doit contenir que des lettres et des espaces.',
        'email.required' => 'L\'email est obligatoire.',
        'email.email' => 'L\'email doit être une adresse email valide.',
        'email.unique' => 'Cette adresse email est déjà utilisée.',
        'telephone.required' => 'Le numéro de téléphone est obligatoire.',
        'telephone.unique' => 'Ce numéro de téléphone est déjà utilisé.',
        'telephone.regex' => 'Le numéro de téléphone doit être au format marocain valide (ex: +212612345678 ou 0612345678).',
        'password.required' => 'Le mot de passe est obligatoire.',
        'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
        'password.regex' => 'Le mot de passe doit contenir au moins une majuscule, une minuscule, un chiffre et un caractère spécial.',
        'adresse.required' => 'L\'adresse est obligatoire.',
        'adresse.min' => 'L\'adresse doit contenir au moins 10 caractères.',
        'role_id.required' => 'Le rôle est obligatoire.',
        'role_id.exists' => 'Le rôle sélectionné n\'existe pas.',
        'departement_id.exists' => 'Le département sélectionné n\'existe pas.'
    ]);

    try {
        // Vérification du rôle directeur
        $directeurRole = Role::where('name', 'directeur')->first();

        if (!$directeurRole) {
            throw new \Exception('Le rôle directeur n\'existe pas dans la base de données.');
        }

        // Si le rôle sélectionné est directeur
        if ($request->input('role_id') == $directeurRole->id) {
            $nombreDirecteurs = Utilisateur::where('role_id', $directeurRole->id)->count();
            
            if ($nombreDirecteurs >= 1) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Un compte directeur existe déjà. Il ne peut y avoir qu\'un seul directeur.');
            }
        }

        // Création de l'utilisateur
        $user = new Utilisateur();
        $user->nom = trim($request->input('nom'));
        $user->prenom = trim($request->input('prenom'));
        $user->email = strtolower(trim($request->input('email')));
        $user->telephone = $request->input('telephone');
        $user->password = Hash::make($request->input('password'));
        $user->adresse = trim($request->input('adresse'));
        $user->role_id = $request->input('role_id');
        $user->is_active = 1; // Vous pouvez ajuster selon votre logique
        $user->account = 1; // Ajustez selon votre logique

        // Gestion du département
        $roleId = $request->input('role_id');
        $departementId = $request->input('departement_id');
        
        $rolesWithDepartement = Role::whereIn('name', ['employee', 'employé', 'responsable_departement', 'responsable departement'])
                                  ->pluck('id')
                                  ->toArray();
        
        if (in_array($roleId, $rolesWithDepartement)) {
            if ($departementId) {
                $user->dep_id = $departementId;
            } else {
                throw new \Exception('Le département est obligatoire pour les rôles employé et responsable.');
            }
        } else {
            $defaultDepartment = Departement::where('name', 'dep_def')->first();
            if (!$defaultDepartment) {
                $defaultDepartment = Departement::create([
                    'name' => 'dep_def',
                    'description' => 'Département par défaut'
                ]);
            }
            $user->dep_id = $defaultDepartment->id;
        }

        $user->save();

        return redirect()->route('admin.home')->with('success', 'Compte créé avec succès !');

    } catch (\Exception $e) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Erreur lors de la création du compte : ' . $e->getMessage());
    }
}
}
