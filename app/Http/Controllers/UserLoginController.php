<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class UserLoginController extends Controller
{
    public function LOGIN()
    {
        if(auth()->check()){
            return redirect()->route('employee.home');
        }
        return view('login_page');
    }

    public function VERIFY_LOGIN(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $email = $request->input('email');
        $password = $request->input('password');
        $user = Utilisateur::where('email', $email)->first();

        if (!$user) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Adresse email non trouvée.');
        }

        if (!Hash::check($password, $user->password)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Mot de passe incorrect.');
        }

        if ($user->account != 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Votre compte est désactivé. Veuillez contacter l\'administrateur.');
        }

        auth()->login($user);
        $user->is_active = 0;
        $user->save();

        $redirectRoutes = [
            1 => 'employee.home',
            2 => 'responsable.home',
            3 => 'directeur.home',
            4 => 'service_achat.home',
            5 => 'admin.home',
            6 => 'comptable.home'
        ];

        if (array_key_exists($user->role_id, $redirectRoutes)) {
            return redirect()->route($redirectRoutes[$user->role_id]);
        }

        return redirect()->route('login')->with('error', 'Rôle non reconnu.');
    }

    public function LOGOUT(Request $request)
    {
        $user = auth()->user();
        if ($user) {
            $user->is_active = 1;
            $user->save();
        }

        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}