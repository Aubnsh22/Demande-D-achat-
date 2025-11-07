<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserLoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\ConsultaionController;
use App\Http\Controllers\SignUpController;
use App\Http\Controllers\ComptesController;

// Routes publiques
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [UserLoginController::class, 'LOGIN'])->name("login");
Route::post('/login', [UserLoginController::class, 'VERIFY_LOGIN'])->name('verification_login');

// Routes authentifiées
Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserLoginController::class, 'LOGOUT'])->name('logout');
    
    // Routes des dashboard par rôle (protégées)
    Route::get('/home/employee', [HomeController::class, 'HOME_E'])->name("employee.home")->middleware('role:employee');
    Route::get('/home/responsable', [HomeController::class, 'HOME_R'])->name("responsable.home")->middleware('role:responsable');
    Route::get('/home/directeur', [HomeController::class, 'HOME_D'])->name("directeur.home")->middleware('role:directeur');
    Route::get('/home/service_achat', [HomeController::class, 'HOME_S'])->name("service_achat.home")->middleware('role:service_achat');
    Route::get('/home/comptable', [HomeController::class, 'HOME_C'])->name("comptable.home")->middleware('role:comptable');
    Route::get('/admin.home', [HomeController::class, 'AdminHome'])->name('admin.home')->middleware('role:admin');
    
    // Gestion des demandes (Employee uniquement)
    Route::prefix('demandes')->middleware('role:employee')->group(function () {
        Route::get('/', [DemandeController::class, 'DemandeShow'])->name('employee_demande');
        Route::post('/', [DemandeController::class, 'Entregistrer'])->name('demande_regitrer');
        
        // Modifications
        Route::post('/modification', [DemandeController::class, 'Employ_Modif'])->name('employer.modifier');

        // Annulation
        Route::delete('/annuler/{id}', [DemandeController::class, 'AnnulerDemande'])->name('employee.annuler.demande');
    });

    // Demande service achat (Service achat uniquement)
    Route::post('/demandes/achat', [DemandeController::class, 'Demande_Achat'])->name('service_achat_demande')->middleware('role:service_achat');

    // Gestion du profil employé
    Route::prefix('profil')->middleware('role:employee')->group(function () {
        Route::get('/', [HomeController::class, 'showProfile'])->name('employee.profile');
        Route::get('/modifier', [HomeController::class, 'editProfile'])->name('employee.profile.edit');
        Route::put('/modifier', [HomeController::class, 'updateProfile'])->name('employee.profile.update');
        Route::get('/photo', [HomeController::class, 'editPhoto'])->name('employee.profile.photo');
        Route::post('/photo', [HomeController::class, 'updatePhoto'])->name('employee.profile.photo.update');
        Route::delete('/photo', [HomeController::class, 'deletePhoto'])->name('employee.profile.photo.delete');
        Route::get('/mot-de-passe', [HomeController::class, 'editPassword'])->name('employee.profile.password');
        Route::put('/mot-de-passe', [HomeController::class, 'updatePassword'])->name('employee.profile.password.update');
    });


    Route::prefix('service_achats/profil')->middleware('role:service_achat')->group(function () {
        Route::get('/', [HomeController::class, 'showprofile_achats'])->name('achats.profile');
        Route::get('/modifier', [HomeController::class, 'editProfile_achats'])->name('achats.profile.edit');
        Route::put('/modifier', [HomeController::class, 'updateprofile_achats'])->name('achats.profile.update');
        Route::get('/photo', [HomeController::class, 'editPhoto_achats'])->name('achats.profile.photo');
        Route::post('/photo', [HomeController::class, 'updatePhoto_achats'])->name('achats.profile.photo.update');
        Route::delete('/photo', [HomeController::class, 'deletePhoto_achats'])->name('achats.profile.photo.delete');
        Route::get('/mot-de-passe', [HomeController::class, 'editPassword_achats'])->name('achats.profile.password');
        Route::put('/mot-de-passe', [HomeController::class, 'updatePassword_achats'])->name('achats.profile.password.update');
    });

    // Gestion du profil responsable
    Route::prefix('responsable/profil')->middleware('role:responsable')->group(function () {
        Route::get('/', [HomeController::class, 'showResponsableProfile'])->name('responsable.profile');
        Route::get('/modifier', [HomeController::class, 'editResponsableProfile'])->name('responsable.profile.edit');
        Route::put('/modifier', [HomeController::class, 'updateResponsableProfile'])->name('responsable.profile.update');
        Route::get('/photo', [HomeController::class, 'editResponsablePhoto'])->name('responsable.profile.photo');
        Route::post('/photo', [HomeController::class, 'updateResponsablePhoto'])->name('responsable.profile.photo.update');
        Route::delete('/photo', [HomeController::class, 'deleteResponsablePhoto'])->name('responsable.profile.photo.delete');
        Route::get('/mot-de-passe', [HomeController::class, 'editResponsablePassword'])->name('responsable.profile.password');
        Route::put('/mot-de-passe', [HomeController::class, 'updateResponsablePassword'])->name('responsable.profile.password.update');
    });


    Route::prefix('directeur/profil')->middleware('role:directeur')->group(function () {
        Route::get('/', [HomeController::class, 'showProfile_directeur'])->name('directeur.profile');
        Route::get('/modifierr', [HomeController::class, 'editProfile_directeur'])->name('directeur.profile.edit');
        Route::put('/modifier', [HomeController::class, 'updateProfile_directeur'])->name('directeur.profile.update');
        Route::get('/photo', [HomeController::class, 'editPhoto_directeur'])->name('directeur.profile.photo');
        Route::post('/photo', [HomeController::class, 'updatePhoto_directeur'])->name('directeur.profile.photo.update');
        Route::delete('/photo', [HomeController::class, 'deletePhoto_directeur'])->name('directeur.profile.photo.delete');
        Route::get('/mot-de-passe', [HomeController::class, 'editPassword_directeur'])->name('directeur.profile.password');
        Route::put('/mot-de-passe', [HomeController::class, 'updatePassword_directeur'])->name('directeur.profile.password.update');
    });


    Route::prefix('admin/profil')->middleware('role:admin')->group(function () {
        Route::get('/', [HomeController::class, 'showAdminProfile'])->name('admin.profile');
        Route::get('/modifier', [HomeController::class, 'editAdminProfile'])->name('admin.profile.edit');
        Route::put('/modifier', [HomeController::class, 'updateAdminProfile'])->name('admin.profile.update');
        Route::get('/photo', [HomeController::class, 'editAdminPhoto'])->name('admin.profile.photo');
        Route::post('/photo', [HomeController::class, 'updateAdminPhoto'])->name('admin.profile.photo.update');
        Route::delete('/photo', [HomeController::class, 'deleteAdminPhoto'])->name('admin.profile.photo.delete');
        Route::get('/mot-de-passe', [HomeController::class, 'editAdminPassword'])->name('admin.profile.password');
        Route::put('/mot-de-passe', [HomeController::class, 'updateAdminPassword'])->name('admin.profile.password.update');
    });

    Route::prefix('comptable/profil')->middleware('role:comptable')->group(function () {
        Route::get('/', [HomeController::class, 'showComptableProfile'])->name('comptable.profile');
        Route::get('/modifier', [HomeController::class, 'editComptableProfile'])->name('comptable.profile.edit');
        Route::put('/modifier', [HomeController::class, 'updateComptableProfile'])->name('comptable.profile.update');
        Route::get('/photo', [HomeController::class, 'editComptablePhoto'])->name('comptable.profile.photo');
        Route::post('/photo', [HomeController::class, 'updateComptablePhoto'])->name('comptable.profile.photo.update');
        Route::delete('/photo', [HomeController::class, 'deleteComptableProfile'])->name('comptable.profile.photo.delete');
        Route::get('/mot-de-passe', [HomeController::class, 'editComptablePassword'])->name('comptable.profile.password');
        Route::put('/mot-de-passe', [HomeController::class, 'updateComptablePassword'])->name('comptable.profile.password.update');
    });

    // Consultations (protégées par rôle)
    Route::prefix('consultations')->group(function () {
        // Employee
        Route::get('/employee', [ConsultaionController::class, 'ConsultationShow'])
            ->name('employee_consultation')
            ->middleware('role:employee');
        
        // Responsable
        Route::get('/responsable', [ConsultaionController::class, 'ConsultationResponsable'])
            ->name('responsable_consultation')
            ->middleware('role:responsable');
        Route::get('/responsable/etat', [ConsultaionController::class, 'ResponsableEtatDemandes'])
            ->name('responsable_etat_demandes')
            ->middleware('role:responsable');
        Route::put('/valider/{demande}', [ConsultaionController::class, 'Resp_Validate'])
            ->name('responsable_validate')
            ->middleware('role:responsable');
        Route::put('/retour/{demande}', [ConsultaionController::class, 'Resp_Retour'])
            ->name('responsable_retour')
            ->middleware('role:responsable');
        Route::post('/retour/show', [ConsultaionController::class, 'Resp_Retour_Show'])
            ->name('responsable_retour_show')
            ->middleware('role:responsable');
        
        // Service achat
        Route::get('/service-achat', [ConsultaionController::class, 'ConsultationShowAchat'])
            ->name('service_achat_consultation')
            ->middleware('role:service_achat');
        Route::get('/service-achat/etat', [ConsultaionController::class, 'ServiceAchatEtatDemandes'])
            ->name('service_achat_etat_demandes')
            ->middleware('role:service_achat');
        Route::get('/service-achat/bande-commande', [ConsultaionController::class, 'ServiceAchatBandeCommande'])
            ->name('service_achat_bande_commande')
            ->middleware('role:service_achat');
       
        // Directeur
        Route::get('/directeur', [DemandeController::class, 'ConsultationDirecteur'])
            ->name('directeur.consultation-demandes')
            ->middleware('role:directeur');
        Route::get('/directeur/suivi-reception', [DemandeController::class, 'DirecteurSuiviReception'])
            ->name('directeur.suivi.reception')
            ->middleware('role:directeur');
        
        // Comptable
        Route::get('/comptable/consultation', [ConsultaionController::class, 'ConsultationComptable'])
            ->name('comptable.consultation')
            ->middleware('role:comptable');
    });

    // Gestion des comptes (Admin uniquement)
    Route::prefix('comptes')->middleware('role:admin')->group(function () {
        Route::get('/creation', [SignUpController::class, 'CreerUnCompte'])->name('creation_compte');
        Route::post('/creation', [SignUpController::class, 'CreationCompte1'])->name('SignUp1');
        Route::get('/liste', [ComptesController::class, 'AffichageComptes'])->name('affichage_des_comptes');
        Route::post('/activated-desactivated', [ComptesController::class, 'ActivatedDesactivated'])->name('activated-desactivated');
    });
    
    // Téléchargement PDF (Directeur uniquement)
    Route::get('/directeur/demandes/{id}/download', [DemandeController::class, 'downloadPdf'])
         ->name('directeur.demande.download')
         ->middleware('role:directeur');
});

// Routes spécifiques hors du middleware auth (à protéger aussi)
Route::post('/directeur/confirmation', [DemandeController::class, 'DirceteurConfirme'])
    ->name('directeur.confirme')
    ->middleware(['auth', 'role:directeur']);

Route::get('/service-achat/bande-commande/{id}/export', [DemandeController::class, 'exportBandeCommande'])
    ->name('service_achat_export_bande_commande')
    ->middleware(['auth', 'role:service_achat']);

Route::get('/Service_Achat/Suivi',[DemandeController::class,'SuiviFacture'])
    ->name('service_achat_suivi_factures')
    ->middleware(['auth', 'role:service_achat']);

Route::post('/reception/store', [DemandeController::class, 'StoreReception'])
    ->name('reception.store')
    ->middleware(['auth', 'role:service_achat']);

Route::post('/cloture', [DemandeController::class, 'Cloture'])
    ->name('comptable.cloture')
    ->middleware(['auth', 'role:comptable']);

// Routes pour le suivi des demandes clôturées (Directeur)
Route::get('/directeur/suivi-cloturees', [DemandeController::class, 'SuiviDemandesCloturees'])
    ->name('directeur.suivi.cloturees')
    ->middleware(['auth', 'role:directeur']);
Route::get('/directeur/rapport-cloture/{id}/download', [DemandeController::class, 'downloadRapportCloture'])
    ->name('directeur.download.rapport.cloture')
    ->middleware(['auth', 'role:directeur']);
Route::get('/directeur/zip-cloture/{id}/download', [DemandeController::class, 'downloadZipCloture'])
    ->name('directeur.download.zip.cloture')
    ->middleware(['auth', 'role:directeur']);

// Routes pour le suivi des demandes clôturées (Service Achat)
Route::get('/service-achat/suivi-cloturees', [DemandeController::class, 'ServiceAchatSuiviDemandesCloturees'])
    ->name('service_achat.suivi.cloturees')
    ->middleware(['auth', 'role:service_achat']);
Route::get('/service-achat/rapport-cloture/{id}/download', [DemandeController::class, 'downloadRapportCloture'])
    ->name('service_achat.download.rapport.cloture')
    ->middleware(['auth', 'role:service_achat']);
Route::get('/service-achat/zip-cloture/{id}/download', [DemandeController::class, 'downloadZipCloture'])
    ->name('service_achat.download.zip.cloture')
    ->middleware(['auth', 'role:service_achat']);

// Route de test pour les PDF (Service Achat)
Route::get('/service-achat/pdf-view', [DemandeController::class, 'ServiceAchatPdfView'])
    ->name('service_achat.pdf.view')
    ->middleware(['auth', 'role:service_achat']);

