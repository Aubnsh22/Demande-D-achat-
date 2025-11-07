<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DemandeServiceAchat;
use App\Models\Demande;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;


class HomeController extends Controller
{
    public function HOME_E(){


      
       if(auth()->user()->role_id==1){
        return view('employee.home');
         }
        else {
            return redirect()->back();
        }
         
        }
    

    public function HOME_R(){


      
       if(auth()->user()->role_id==2){
        return view('responsable.home');
       }
       else {
        return redirect()->back();
       }
       }

    public function HOME_D(){
        if(auth()->user()->role_id==3){
            // Get statistics for the director dashboard
            $totalDemandes = Demande::count();
            $demandesCloturees = Demande::where('statut', 6)->count();
            $demandesEnReception = Demande::whereIn('statut', [4, 5])->count();
            $demandesEnAttente = Demande::where('statut', 1)->count();
            
            return view('directeur.home', compact('totalDemandes', 'demandesCloturees', 'demandesEnReception', 'demandesEnAttente'));
        }
        else {
            return redirect()->back();
        }
    }
    public function HOME_S(){


      
       if(auth()->user()->role_id==4){
        return view('service_achat.home');
       }
       else{
        return redirect()->back();
       }
        
       }

      public function AdminHome(){

         if(auth()->user()->role_id==5){
        return view('admin.home');
       }
       else{
        return redirect()->back();
       }

      }

      public function HOME_C(){
         if(auth()->user()->role_id==6){
            return view('comptable.home');
         }
         else{
            return redirect()->back();
         }
      }

      // Méthodes de gestion du profil employé
      public function showProfile(){
         if(auth()->user()->role_id == 1){
            $user = auth()->user();
            return view('employee.profile.show', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function showprofile_achats(){
         if(auth()->user()->role_id == 4){
            $user = auth()->user();
            return view('service_achat.profile.show', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

       public function showprofile_directeur(){
         if(auth()->user()->role_id == 3){
            $user = auth()->user();
            return view('directeur.profile.show', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function editProfile(){
         if(auth()->user()->role_id == 1){
            $user = auth()->user();
            return view('employee.profile.edit', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

       public function editProfile_directeur(){
         if(auth()->user()->role_id == 3){
            $user = auth()->user();
            return view('directeur.profile.edit', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function editProfile_achats(){
         if(auth()->user()->role_id == 4){
            $user = auth()->user();
            return view('service_achat.profile.edit', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function updateProfile(Request $request){
         if(auth()->user()->role_id != 1){
            return redirect()->back();
         }

         

         $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . auth()->id(),
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:500',
         ]);

         $user = auth()->user();
         $user->update([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
         ]);

         return redirect()->route('employee.profile')->with('success', 'Profil mis à jour avec succès.');
      }


      public function updateProfile_directeur(Request $request){
         if(auth()->user()->role_id != 3){
            return redirect()->back();
         }

         

         $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . auth()->id(),
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:500',
         ]);

         $user = auth()->user();
         $user->update([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
         ]);

         return redirect()->route('directeur.profile')->with('success', 'Profil mis à jour avec succès.');
      }


      public function updateprofile_achats(Request $request){
         if(auth()->user()->role_id != 4){
            return redirect()->back();
         }

         

         $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . auth()->id(),
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:500',
         ]);

         $user = auth()->user();
         $user->update([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
         ]);

         return redirect()->route('service_achat.home')->with('success', 'Profil mis à jour avec succès.');
      }


      public function editPhoto(){
         if(auth()->user()->role_id == 1){
            $user = auth()->user();
            return view('employee.profile.photo', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      

      public function updatePhoto(Request $request){
         if(auth()->user()->role_id != 1){
            return redirect()->back();
         }

         $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
         ]);

         $user = auth()->user();

         // Supprimer l'ancienne photo si elle existe
         if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
         }

         // Stocker la nouvelle photo
         $path = $request->file('profile_photo')->store('profile_photos', 'public');

         $user->update([
            'profile_photo' => $path,
         ]);

         return redirect()->route('employee.profile')->with('success', 'Photo de profil mise à jour avec succès.');
      }



      public function editPhoto_directeur(){
         if(auth()->user()->role_id == 3){
            $user = auth()->user();
            return view('directeur.profile.photo', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function updatePhoto_directeur(Request $request){
         if(auth()->user()->role_id != 3){
            return redirect()->back();
         }

         $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
         ]);

         $user = auth()->user();

         // Supprimer l'ancienne photo si elle existe
         if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
         }

         // Stocker la nouvelle photo
         $path = $request->file('profile_photo')->store('profile_photos', 'public');

         $user->update([
            'profile_photo' => $path,
         ]);

         return redirect()->route('directeur.profile')->with('success', 'Photo de profil mise à jour avec succès.');
      }



       public function editPhoto_achats(){
         if(auth()->user()->role_id == 4){
            $user = auth()->user();
            return view('service_achat.profile.photo', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function updatePhoto_achats(Request $request){
         if(auth()->user()->role_id != 4){
            return redirect()->back();
         }

         $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
         ]);

         $user = auth()->user();

         // Supprimer l'ancienne photo si elle existe
         if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
         }

         // Stocker la nouvelle photo
         $path = $request->file('profile_photo')->store('profile_photos', 'public');

         $user->update([
            'profile_photo' => $path,
         ]);

         return redirect()->route('service_achat.home')->with('success', 'Photo de profil mise à jour avec succès.');
      }

      public function deletePhoto(){
         if(auth()->user()->role_id != 1){
            return redirect()->back();
         }

         $user = auth()->user();

         // Supprimer la photo si elle existe
         if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
         }

         $user->update([
            'profile_photo' => null,
         ]);

         return redirect()->route('employee.profile')->with('success', 'Photo de profil supprimée avec succès.');
      }

      public function deletePhoto_directeur(){
         if(auth()->user()->role_id != 3){
            return redirect()->back();
         }

         $user = auth()->user();

         // Supprimer la photo si elle existe
         if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
         }

         $user->update([
            'profile_photo' => null,
         ]);

         return redirect()->route('directeur.profile')->with('success', 'Photo de profil supprimée avec succès.');
      }



      public function deletePhoto_achats(){
         if(auth()->user()->role_id != 4){
            return redirect()->back();
         }

         $user = auth()->user();

         // Supprimer la photo si elle existe
         if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
         }

         $user->update([
            'profile_photo' => null,
         ]);

         return redirect()->route('service_achat.home')->with('success', 'Photo de profil supprimée avec succès.');
      }
      public function editPassword(){
         if(auth()->user()->role_id == 1){
            $user = auth()->user();
            return view('employee.profile.password', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

       public function editPassword_directeur(){
         if(auth()->user()->role_id == 3){
            $user = auth()->user();
            return view('directeur.profile.password', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }


      public function updatePassword(Request $request){
         if(auth()->user()->role_id != 1){
            return redirect()->back();
         }

         $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
         ]);

         $user = auth()->user();

         // Vérifier le mot de passe actuel
         if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
         }

         $user->update([
            'password' => Hash::make($request->password),
         ]);

         return redirect()->route('employee.profile')->with('success', 'Mot de passe mis à jour avec succès.');
      }



      

      public function updatePassword_directeur(Request $request){
         if(auth()->user()->role_id != 3){
            return redirect()->back();
         }

         $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
         ]);

         $user = auth()->user();

         // Vérifier le mot de passe actuel
         if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
         }

         $user->update([
            'password' => Hash::make($request->password),
         ]);

         return redirect()->route('directeur.profile')->with('success', 'Mot de passe mis à jour avec succès.');
      }





      public function editPassword_achats(){
         if(auth()->user()->role_id == 4){
            $user = auth()->user();
            return view('employee.profile.password', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function updatePassword_achats(Request $request){
         if(auth()->user()->role_id != 4){
            return redirect()->back();
         }

         $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
         ]);

         $user = auth()->user();

         // Vérifier le mot de passe actuel
         if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
         }

         $user->update([
            'password' => Hash::make($request->password),
         ]);

         return redirect()->route('service_achat.profile')->with('success', 'Mot de passe mis à jour avec succès.');
      }
      // Méthodes de gestion du profil responsable
      public function showResponsableProfile(){
         if(auth()->user()->role_id == 2){
            $user = auth()->user();
            return view('responsable.profile.show', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function editResponsableProfile(){
         if(auth()->user()->role_id == 2){
            $user = auth()->user();
            return view('responsable.profile.edit', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function updateResponsableProfile(Request $request){
         if(auth()->user()->role_id != 2){
            return redirect()->back();
         }

         $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . auth()->id(),
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:500',
         ]);

         $user = auth()->user();
         $user->update([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
         ]);

         return redirect()->route('responsable.profile')->with('success', 'Profil mis à jour avec succès.');
      }

      public function editResponsablePhoto(){
         if(auth()->user()->role_id == 2){
            $user = auth()->user();
            return view('responsable.profile.photo', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function updateResponsablePhoto(Request $request){
         if(auth()->user()->role_id != 2){
            return redirect()->back();
         }

         $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
         ]);

         $user = auth()->user();

         // Supprimer l'ancienne photo si elle existe
         if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
         }

         // Stocker la nouvelle photo
         $path = $request->file('profile_photo')->store('profile_photos', 'public');

         $user->update([
            'profile_photo' => $path,
         ]);

         return redirect()->route('responsable.profile')->with('success', 'Photo de profil mise à jour avec succès.');
      }

      public function deleteResponsablePhoto(){
         if(auth()->user()->role_id != 2){
            return redirect()->back();
         }

         $user = auth()->user();

         // Supprimer la photo si elle existe
         if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
         }

         $user->update([
            'profile_photo' => null,
         ]);

         return redirect()->route('responsable.profile')->with('success', 'Photo de profil supprimée avec succès.');
      }

      public function editResponsablePassword(){
         if(auth()->user()->role_id == 2){
            $user = auth()->user();
            return view('responsable.profile.password', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function updateResponsablePassword(Request $request){
         if(auth()->user()->role_id != 2){
            return redirect()->back();
         }

         $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
         ]);

         $user = auth()->user();

         // Vérifier le mot de passe actuel
         if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
         }

         $user->update([
            'password' => Hash::make($request->password),
         ]);

         return redirect()->route('responsable.profile')->with('success', 'Mot de passe mis à jour avec succès.');
      }

      ///////////////////////////////////////////////////
      public function showAdminProfile(){
         if(auth()->user()->role_id == 5){
            $user = auth()->user();
            return view('admin.profile.show', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function editAdminProfile(){
         if(auth()->user()->role_id == 5){
            $user = auth()->user();
            return view('admin.profile.edit', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function updateAdminProfile(Request $request){
         if(auth()->user()->role_id != 5){
            return redirect()->back();
         }

         $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . auth()->id(),
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:500',
         ]);

         $user = auth()->user();
         $user->update([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
         ]);

         return redirect()->route('admin.profile')->with('success', 'Profil mis à jour avec succès.');
      }

      public function editAdminPhoto(){
         if(auth()->user()->role_id == 5){
            $user = auth()->user();
            return view('admin.profile.photo', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function updateAdminPhoto(Request $request){
         if(auth()->user()->role_id != 5){
            return redirect()->back();
         }

         $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
         ]);

         $user = auth()->user();

         // Supprimer l'ancienne photo si elle existe
         if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
         }

         // Stocker la nouvelle photo
         $path = $request->file('profile_photo')->store('profile_photos', 'public');

         $user->update([
            'profile_photo' => $path,
         ]);

         return redirect()->route('admin.profile')->with('success', 'Photo de profil mise à jour avec succès.');
      }

      public function deleteAdminPhoto(){
         if(auth()->user()->role_id != 5){
            return redirect()->back();
         }

         $user = auth()->user();

         // Supprimer la photo si elle existe
         if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
         }

         $user->update([
            'profile_photo' => null,
         ]);

         return redirect()->route('admin.profile')->with('success', 'Photo de profil supprimée avec succès.');
      }

      public function editAdminPassword(){
         if(auth()->user()->role_id == 5){
            $user = auth()->user();
            return view('admin.profile.password', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function updateAdminPassword(Request $request){
         if(auth()->user()->role_id != 5){
            return redirect()->back();
         }

         $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
         ]);

         $user = auth()->user();

         // Vérifier le mot de passe actuel
         if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
         }

         $user->update([
            'password' => Hash::make($request->password),
         ]);

         return redirect()->route('admin.profile')->with('success', 'Mot de passe mis à jour avec succès.');
      }


      public function showComptableProfile(){
         if(auth()->user()->role_id == 6){
            $user = auth()->user();
            return view('comptable.profile.show', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function editComptableProfile(){
         if(auth()->user()->role_id == 6){
            $user = auth()->user();
            return view('comptable.profile.edit', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function updateComptableProfile(Request $request){
         
         if(auth()->user()->role_id != 6){
            
            return redirect()->back();
         }
         $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . auth()->id(),
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:500',
         ]);

         $user = auth()->user();
         $user->update([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'adresse' => $request->adresse,
         ]);
         

         return redirect()->route('comptable.home')->with('success', 'Profil mis à jour avec succès.');
      }

      public function editComptablePhoto(){
         if(auth()->user()->role_id == 6){
           
            $user = auth()->user();
            return view('comptable.profile.photo', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function updateComptablePhoto(Request $request){

         if(auth()->user()->role_id != 6){
            return redirect()->back();
         }

         $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
         ]);

         $user = auth()->user();

         // Supprimer l'ancienne photo si elle existe
         if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
         }

         // Stocker la nouvelle photo
         $path = $request->file('profile_photo')->store('profile_photos', 'public');

         $user->update([
            'profile_photo' => $path,
         ]);

         return redirect()->route('comptable.profile')->with('success', 'Photo de profil mise à jour avec succès.');
      }

      public function deleteComptablePhoto(){
         if(auth()->user()->role_id != 6){
            return redirect()->back();
         }

         $user = auth()->user();

         // Supprimer la photo si elle existe
         if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
         }

         $user->update([
            'profile_photo' => null,
         ]);

         return redirect()->route('comptable.profile')->with('success', 'Photo de profil supprimée avec succès.');
      }

      public function editComptablePassword(){
         if(auth()->user()->role_id == 6){
            $user = auth()->user();
            return view('comptable.profile.password', compact('user'));
         }
         else {
            return redirect()->back();
         }
      }

      public function updateComptablePassword(Request $request){
         if(auth()->user()->role_id != 6){
            return redirect()->back();
         }

         $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
         ]);

         $user = auth()->user();

         // Vérifier le mot de passe actuel
         if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
         }

         $user->update([
            'password' => Hash::make($request->password),
         ]);

         return redirect()->route('comptable.profile')->with('success', 'Mot de passe mis à jour avec succès.');
      }

    

    }

