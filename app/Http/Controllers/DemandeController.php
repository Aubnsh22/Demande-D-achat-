<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use App\Models\Demande;
use App\Models\Justificatif;
use App\Models\DemandeServiceAchat;
use App\Models\Fournisseur;
use App\Models\Utilisateur;
use Barryvdh\DomPDF\Facade\PDF;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\Reception;
use App\Models\Cloture;
use Illuminate\Support\Facades\Log;


class DemandeController extends Controller
{
    public function DemandeShow(){
        return view('employee.employee_demande');
    }

    public function Entregistrer(Request $requst){
        $demande = new Demande();
        $demande->titre = $requst->input('titre');
        $demande->description_besoins=$requst->input('description');
        $demande->statut=1;
        $demande->date_demande=now();
        $demande->user_id=auth()->user()->id;

        
        $demande->save();
        return redirect()->back()->with('success','Demande enregistrée avec succès');

    }

    public function Employ_Modif(Request $request){
        // Validation des données
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'id' => 'required|exists:demandes,id'
        ]);

        $demande = Demande::find($request->id);

        if (!$demande) {
            return redirect()->route('employee_consultation')
                           ->with('error', 'Demande introuvable.');
        }

        // Vérifier que la demande appartient à l'utilisateur connecté
        if ($demande->user_id !== auth()->user()->id) {
            return redirect()->route('employee_consultation')
                           ->with('error', 'Vous n\'êtes pas autorisé à modifier cette demande.');
        }

        // Mettre à jour la demande
        $demande->description_besoins = $request->input('description');
        $demande->titre = $request->input('titre');
        $demande->statut = 1; // Remettre en attente de validation
        $demande->message = null; // Effacer l'ancien message de modification
        $demande->save();

        return redirect()->route('employee_consultation')
                       ->with('success', 'Demande modifiée et renvoyée pour validation avec succès.');
    }

    public function AnnulerDemande($id){
        $demande = Demande::find($id);

        // Vérifier que la demande existe
        if (!$demande) {
            return redirect()->back()->with('error', 'Demande introuvable.');
        }

        // Vérifier que l'utilisateur est propriétaire de la demande
        if ($demande->user_id !== auth()->user()->id) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à annuler cette demande.');
        }

        // Vérifier que la demande peut être annulée (statut = 1 : En attente)
        if ($demande->statut !== 1) {
            return redirect()->back()->with('error', 'Cette demande ne peut plus être annulée car elle a déjà été traitée par le responsable.');
        }

        // Supprimer la demande
        $demande->delete();

        return redirect()->route('employee_consultation')->with('success', 'Demande annulée avec succès.');
    }

   public function Demande_Achat(Request $request)
{
    $nom = $request->input('nom_produit');
    $quantite = $request->input('quantite');
    $prix = $request->input('prix');
    $fournisseur_id = $request->input('fournisseur_id');
    $commentaire = $request->input('commentaire');
    $demande_id = $request->demande_id;

    
    $fournisseur = Fournisseur::findOrFail($fournisseur_id);

    
    $demandeAchat = new DemandeServiceAchat();
    $demandeAchat->nom_produit = $nom;
    $demandeAchat->nom_fournisseur = $fournisseur->nom;
    $demandeAchat->date_livraison = now();
    $demandeAchat->quantite = $quantite;
    $demandeAchat->montant = $prix * $quantite;
    $demandeAchat->fournisseur_id = $fournisseur_id;
    $demandeAchat->commentaire = $commentaire;
    $demandeAchat->demande_id = $demande_id;
    
    
    $demandeAchat->save();

    
    $demande = Demande::findOrFail($demande_id);

    // Génération du PDF
    $pdf = Pdf::loadView('pdf.pdf_achat', [
        'demande_id' => $demande_id,
        'nom_produit' => $nom,
        'quantite' => $quantite,
        'montant' => $prix * $quantite,
        'fournisseur_nom' => $fournisseur->nom,
        'fournisseur_id' => $fournisseur_id,
        'commentaire' => $commentaire,
        'demande' => $demande,
        'demandeAchat' => $demandeAchat
    ]);

    
    $pdfPath = 'demandes_achat/pdf/demande_'.$demandeAchat->id.'.pdf';
    Storage::disk('public')->put($pdfPath, $pdf->output());

    
    $demandeAchat->pdf_path = $pdfPath;
    $demandeAchat->save();

   
    $demande->statut = 3; 
    $demande->save();

    
    if ($request->hasFile('justificatifs')) {
        foreach ($request->file('justificatifs') as $file) {
            $path = $file->store('justificatifs', 'public');
            $justif = new Justificatif();
            $justif->fichier = $path;
            $justif->demande_service_achat_id = $demandeAchat->id;
            $justif->save();
        }
    }

  
    return redirect()->back()
        ->with('success', 'Demande validée avec succès')
        ;
}

public function showPdf()
{
    $demandesAchat = DemandeServiceAchat::all();
    $pdfsExistants = [];

    foreach ($demandesAchat as $demande) {
        if ($demande->pdf_path && Storage::disk('public')->exists($demande->pdf_path)) {
            $pdfsExistants[] = [
                'id' => $demande->id,
                'pdf_path' => asset('storage/' . $demande->pdf_path),
                'nom' => basename($demande->pdf_path),
            ];
        }
    }

    return view('directeur.home', compact('pdfsExistants'));
}

public function downloadPdf($id)
{
    $demandeAchat = DemandeServiceAchat::findOrFail($id);
    
    if (!Storage::disk('public')->exists($demandeAchat->pdf_path)) {
        abort(404);
    }

    return response()->download(storage_path('app/public/'.$demandeAchat->pdf_path));
}
public function DirecteurSuiviReception(Request $request)
{
    try {
        // Base query for demandes with related data
        $query = Demande::with([
            'DemandeServiceAchat.Fournisseur',
            'Utilisateur.Departement',
            'Reception',
            'Cloture'
        ])->whereIn('statut', [3, 4, 5, 6, 7])
          ->orderBy('created_at', 'desc');

        // Apply status filter if provided
        if ($request->has('status') && $request->status !== '') {
            $query->where('statut', $request->status);
        }

        // Apply department filter if provided
        if ($request->has('departement') && $request->departement !== '') {
            $query->whereHas('Utilisateur.Departement', function ($q) use ($request) {
                $q->where('id', $request->departement);
            });
        }

        // Filter by date range on created_at
        if ($request->filled('date_debut')) {
            $query->where('created_at', '>=', $request->date_debut);
        }
        
        if ($request->filled('date_fin')) {
            $query->where('created_at', '<=', $request->date_fin . ' 23:59:59');
        }

        // Paginate results (10 items per page)
        $demandes = $query->paginate(10)->appends($request->query());

        // Get all departments for filter dropdown
        $departements = \App\Models\Departement::all();

        return view('directeur.suivi_reception', compact('demandes', 'departements'));

    } catch (\Exception $e) {
        Log::error('Error in DirecteurSuiviReception: ' . $e->getMessage());
        return view('directeur.suivi_reception', [
            'demandes' => collect(),
            'departements' => collect()
        ])->with('error', 'Une erreur est survenue lors du chargement des données.');
    }
}

    public function ConsultationDirecteur(Request $request)
    {
        try {
            // Récupérer toutes les demandes avec leurs relations complètes
            $query = DemandeServiceAchat::with([
                'Demande.Utilisateur.Departement',
                'Demande.Utilisateur.Role',
                'Fournisseur'
            ])->whereHas('Demande', function($query) {
                $query->where('statut', 3); // Filtrer seulement les demandes avec statut 3
            });

            // Filter by department
            if ($request->filled('departement')) {
                $query->whereHas('Demande.Utilisateur', function($q) use ($request) {
                    $q->where('dep_id', $request->departement);
                });
            }

            // Filter by search term
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('nom_produit', 'LIKE', "%{$search}%")
                      ->orWhereHas('Fournisseur', function($fq) use ($search) {
                          $fq->where('nom', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('Demande', function($dq) use ($search) {
                          $dq->where('titre', 'LIKE', "%{$search}%")
                            ->orWhere('description_besoins', 'LIKE', "%{$search}%");
                      });
                });
            }

            $demandesAchat = $query->get();

            $data = [];

            foreach ($demandesAchat as $demande) {
                // Vérification plus robuste de l'existence du PDF
                $pdfExists = false;
                if ($demande->pdf_path) {
                    $pdfExists = Storage::disk('public')->exists($demande->pdf_path);
                    // Si la vérification Storage échoue, vérifier directement le fichier
                    if (!$pdfExists) {
                        $fullPath = storage_path('app/public/' . $demande->pdf_path);
                        $pdfExists = file_exists($fullPath);
                    }
                }

                // Vérification des relations essentielles
                if (!$demande->Demande || !$demande->Demande->Utilisateur) {
                    \Log::warning("Missing relationship data for DemandeServiceAchat ID: " . $demande->id);
                    continue; 
                }

                // Récupérer le responsable du département
                $responsableDepartement = Utilisateur::where('dep_id', $demande->Demande->Utilisateur->dep_id)
                                            ->where('role_id', 2)
                                            ->first();

                // Récupérer l'approbateur du service d'achat
                $serviceAchatApprobateur = Utilisateur::where('role_id', 4)
                                            ->first();

                // Gérer le département - utiliser le nom du département ou une valeur par défaut
                $departementNom = 'Non défini';
                if ($demande->Demande->Utilisateur->Departement) {
                    $departementNom = $demande->Demande->Utilisateur->Departement->name;
                }

                // Gérer le fournisseur - utiliser le nom du fournisseur depuis la relation ou le champ texte
                $fournisseurNom = 'Non défini';
                if ($demande->Fournisseur) {
                    $fournisseurNom = $demande->Fournisseur->nom;
                } elseif ($demande->nom_fournisseur) {
                    $fournisseurNom = $demande->nom_fournisseur;
                }

                $data[] = [
                    'demande_service_achat_id' => $demande->id,
                    'demande_id' => $demande->Demande->id,
                    'user_nom' => $demande->Demande->Utilisateur->nom,
                    'user_prenom' => $demande->Demande->Utilisateur->prenom,
                    'departement_nom' => $demande->Demande->Utilisateur->nom,
                    'responsable_departement' => $demande->Demande->Utilisateur->nom,
                    'service_achat_approbateur' => $serviceAchatApprobateur ? $serviceAchatApprobateur->nom . ' ' . $serviceAchatApprobateur->prenom : 'Non défini',
                    'pdf_info' => $pdfExists ? [
                        'id' => $demande->id,
                        'pdf_path' => asset('storage/' . $demande->pdf_path),
                        'nom' => basename($demande->pdf_path),
                    ] : null,
                    'produit_info' => [
                        'nom_produit' => $demande->nom_produit,
                        'fournisseur' => $fournisseurNom,
                        'quantite' => $demande->quantite,
                        'montant' => $demande->montant,
                        'date_livraison' => $this->formatDateString($demande->date_livraison),
                    ]
                ];
            }

            $demandeAchat = DemandeServiceAchat::latest()->first();

            return view('directeur.consultation', [
                'data' => $data,
                'demandeAchat' => $demandeAchat
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in ConsultationDirecteur: ' . $e->getMessage());
            return view('directeur.consultation', [
                'data' => [],
                'demandeAchat' => null
            ])->with('error', 'Une erreur est survenue lors du chargement des données.');
        }
    }


private function formatDateString($dateString)
{
    try {
        // If it's already a Carbon instance, format it
        if ($dateString instanceof Carbon) {
            return $dateString->format('d/m/Y');
        }

        // If it's a string, try to parse it
        if (is_string($dateString) && !empty($dateString)) {
            return Carbon::parse($dateString)->format('d/m/Y');
        }

        // Return the original value if we can't parse it
        return $dateString;
    } catch (\Exception $e) {
        // If parsing fails, return the original string
        return $dateString;
    }
}


   public function DirceteurConfirme(Request $request){
    $demande = Demande::find($request->id);

    if (!$demande) {
        return redirect()->back()->with('error', 'Demande introuvable.');
    }

    $demande->statut = 4;
    $demande->save();

    $reception = new Reception();
    $reception->demande_id = $demande->id;
    $reception->recetion_finale = 0;
    $reception->quantite_recue = 0;
    $reception->date_reception=now();
    $reception->save();
    
    return redirect()->back()->with('success', 'Demande confirmée avec succès');

   }
   public function SuiviFacture()
{
    $query = DemandeServiceAchat::with([
        'Demande.Reception',
        'Demande.Utilisateur.Departement',
        'Fournisseur'
    ])
    ->whereHas('Demande', function ($query) {
        $query->whereIn('statut', [5, 6, 7]);
    })
    ->orderBy('created_at', 'desc');

    $totalAchats = $query->count(); // Calculate the total count of all confirmed factures

    $achats = $query->paginate(10); // Paginate with 10 items per page

    // Ensure all demandes have a Reception record (only for the paginated items)
    foreach ($achats as $achat) {
        if ($achat->Demande && !$achat->Demande->Reception) {
            // Create a Reception record if it doesn't exist
            $reception = new Reception();
            $reception->demande_id = $achat->Demande->id;
            $reception->recetion_finale = 0; // Note: Typo in 'recetion_finale' (should be 'reception_finale'?)
            $reception->quantite_recue = 0;
            $reception->date_reception = now();
            $reception->save();
            
            // Refresh the relationship
            $achat->Demande->setRelation('Reception', $reception);
        }
    }

    return view('service_achat.suivi_factures', compact('achats', 'totalAchats'));
}
   public function StoreReception(Request $request){
    \Log::info('StoreReception called with data:', $request->all());
    
    // Validation des données
    $request->validate([
        'achat_id' => 'required|exists:demande_service_achats,id',
        'quantite_reception' => 'required|integer|min:1',
        'commentaire' => 'nullable|string|max:1000'
    ]);

    $achat = DemandeServiceAchat::find($request->achat_id);

    if (!$achat || !$achat->Demande || !$achat->Demande->Reception) {
        return redirect()->back()->with('error', 'Données de réception introuvables.');
    }

    $reception = $achat->Demande->Reception;
    $nouvelleQuantite = $request->input('quantite_reception');
    $commentaire = $request->input('commentaire');

    // Vérifier que la quantité ne dépasse pas le total commandé
    if (($reception->quantite_recue + $nouvelleQuantite) > $achat->quantite) {
        return redirect()->back()->with('error', 'La quantité reçue ne peut pas dépasser la quantité commandée.');
    }

    // Mettre à jour la quantité reçue
    $reception->quantite_recue += $nouvelleQuantite;
    $reception->date_reception = now();

    // Ajouter le commentaire s'il existe
    if ($commentaire) {
        $reception->commentaire = $reception->commentaire ?
            $reception->commentaire . "\n" . now()->format('d/m/Y H:i') . ": " . $commentaire :
            now()->format('d/m/Y H:i') . ": " . $commentaire;
    }

    // Vérifier si la réception est complète
    if ($reception->quantite_recue >= $achat->quantite) {
        $reception->recetion_finale = 1;
        $achat->Demande->statut = 6; // Statut 5 = Réception complète
        $achat->Demande->save();
    } else {
        $reception->recetion_finale = 0;
    }

    $reception->save();

    $pourcentage = round(($reception->quantite_recue / $achat->quantite) * 100);
    $message = $reception->recetion_finale ?
        "Réception complète ! Statut mis à jour." :
        "Réception partielle enregistrée ({$pourcentage}%).";

    return redirect()->back()->with('success', $message);
   }


   public function Cloture(Request $request){
    $request->validate([
        'id' => 'required|exists:demande_service_achats,id',
        'commentaire' => 'nullable|string|max:1000',
        'cloture_pdfs.*' => 'nullable|file|mimes:pdf|max:10240'
    ]);

    $achat = DemandeServiceAchat::find($request->id);
   
    $cloture = new Cloture();
    $cloture->date_cloture = now();
    $cloture->commentaire = $request->commentaire;
    $cloture->demande_id = $achat->demande_id;
    
    // Gérer l'upload des PDFs
    if ($request->hasFile('cloture_pdfs')) {
        $pdfPaths = [];
        foreach ($request->file('cloture_pdfs') as $file) {
            $path = $file->store('cloture_pdfs', 'public');
            $pdfPaths[] = $path;
        }
        $cloture->cloture_pdf = json_encode($pdfPaths);
    }
    
    $cloture->save();
    
    // Générer le PDF de clôture
    $demande = $achat->Demande;
    $pdf = PDF::loadView('pdf.pdf_cloture', [
        'demande' => $demande,
        'achat' => $achat,
        'cloture' => $cloture
    ]);

    // Sauvegarder le PDF
    $pdfPath = 'cloture_pdfs/rapport_cloture_demande_'.$demande->id.'.pdf';
    Storage::disk('public')->put($pdfPath, $pdf->output());
    
    // Mettre à jour le chemin du PDF dans la clôture
    $cloture->rapport_pdf_path = $pdfPath;
    $cloture->save();
    
    $achat->Demande->statut = 7; // Statut 7 = Cloturé
    $achat->Demande->save();
    
    return redirect()->back()->with('success', 'Clôture enregistrée avec succès');
   }

public function SuiviDemandesCloturees(Request $request)
{
    try {
        // Base query for closed demands (statut = 7)
        $query = Demande::with([
            'DemandeServiceAchat.Fournisseur',
            'Utilisateur.Departement',
            'Reception',
            'Cloture'
        ])->where('statut', 7);

        // Filter by department
        if ($request->filled('departement')) {
            $query->whereHas('Utilisateur', function($q) use ($request) {
                $q->where('dep_id', $request->departement);
            });
        }

        // Filter by date range
        if ($request->filled('date_debut')) {
            $query->whereHas('Cloture', function($q) use ($request) {
                $q->where('date_cloture', '>=', $request->date_debut);
            });
        }
        
        if ($request->filled('date_fin')) {
            $query->whereHas('Cloture', function($q) use ($request) {
                $q->where('date_cloture', '<=', $request->date_fin);
            });
        }

        // Sort by ID in descending order (latest first)
        $query->orderBy('id', 'desc');

        // Paginate results (10 items per page)
        $demandesCloturees = $query->paginate(2)->appends($request->query());
        
        // Get all departments for the filter dropdown
        $departements = \App\Models\Departement::all();

        return view('directeur.suivi_cloturees', compact('demandesCloturees', 'departements'));

    } catch (\Exception $e) {
        Log::error('Error in SuiviDemandesCloturees: ' . $e->getMessage());
        return view('directeur.suivi_cloturees', [
            'demandesCloturees' => collect(),
            'departements' => collect()
        ])->with('error', 'Une erreur est survenue lors du chargement des données.');
    }
}

public function ServiceAchatSuiviDemandesCloturees(Request $request)
{
    $query = Demande::with([
        'DemandeServiceAchat.Fournisseur',
        'Utilisateur.Departement',
        'Reception',
        'Cloture'
    ])->where('statut', 7);

    // Filter by department
    if ($request->filled('departement')) {
        $query->whereHas('Utilisateur', function($q) use ($request) {
            $q->where('dep_id', $request->departement);
        });
    }

    // Filter by date range
    if ($request->filled('date_debut')) {
        $query->whereHas('Cloture', function($q) use ($request) {
            $q->where('date_cloture', '>=', $request->date_debut);
        });
    }
    
    if ($request->filled('date_fin')) {
        $query->whereHas('Cloture', function($q) use ($request) {
            $q->where('date_cloture', '<=', $request->date_fin);
        });
    }

    // Sort by ID in descending order (latest first)
    $query->orderBy('id', 'desc');

    $demandesCloturees = $query->get();
    
    // Get all departments for the filter dropdown
    $departements = \App\Models\Departement::all();

    return view('service_achat.suivi_cloturees', compact('demandesCloturees', 'departements'));
}
public function downloadRapportCloture($id)
{
    $cloture = Cloture::findOrFail($id);

    if (!$cloture->rapport_pdf_path || !Storage::disk('public')->exists($cloture->rapport_pdf_path)) {
        abort(404, 'Rapport PDF introuvable');
    }

    return response()->download(storage_path('app/public/'.$cloture->rapport_pdf_path));
}

public function downloadZipCloture($id)
{
    $cloture = Cloture::findOrFail($id);
    $demande = $cloture->Demande;

    // Créer un nom unique pour le fichier ZIP
    $zipFileName = 'cloture_demande_' . $demande->id . '_' . time() . '.zip';
    $zipPath = storage_path('app/temp/' . $zipFileName);

    // Créer le dossier temp s'il n'existe pas
    if (!file_exists(storage_path('app/temp'))) {
        mkdir(storage_path('app/temp'), 0755, true);
    }

    // Créer le fichier ZIP
    $zip = new \ZipArchive();
    if ($zip->open($zipPath, \ZipArchive::CREATE) !== TRUE) {
        abort(500, 'Impossible de créer le fichier ZIP');
    }

    // Ajouter le rapport PDF généré automatiquement
    if ($cloture->rapport_pdf_path && Storage::disk('public')->exists($cloture->rapport_pdf_path)) {
        $rapportPath = storage_path('app/public/' . $cloture->rapport_pdf_path);
        $zip->addFile($rapportPath, 'rapport_cloture_demande_' . $demande->id . '.pdf');
    }

    // Ajouter les PDFs du comptable
    if ($cloture->cloture_pdf) {
        $pdfPaths = json_decode($cloture->cloture_pdf, true);
        if ($pdfPaths && is_array($pdfPaths)) {
            foreach ($pdfPaths as $index => $pdfPath) {
                if (Storage::disk('public')->exists($pdfPath)) {
                    $fullPath = storage_path('app/public/' . $pdfPath);
                    $fileName = 'document_comptable_' . ($index + 1) . '.pdf';
                    $zip->addFile($fullPath, $fileName);
                }
            }
        }
    }

    $zip->close();

    // Télécharger le fichier ZIP et le supprimer après
    return response()->download($zipPath)->deleteFileAfterSend(true);
}

public function testPdfDisplay()
{
    $demandesAchat = DemandeServiceAchat::whereHas('Demande', function($query) {
        $query->where('statut', 3);
    })->get();

    $debug = [];
    foreach ($demandesAchat as $demande) {
        $debug[] = [
            'id' => $demande->id,
            'pdf_path' => $demande->pdf_path,
            'file_exists' => $demande->pdf_path ? Storage::disk('public')->exists($demande->pdf_path) : false,
            'full_path' => $demande->pdf_path ? storage_path('app/public/' . $demande->pdf_path) : null,
            'url' => $demande->pdf_path ? asset('storage/' . $demande->pdf_path) : null,
        ];
    }

    return response()->json($debug);
}

public function ServiceAchatPdfView()
{
    // Récupérer toutes les demandes avec PDF générés (statut 3 et plus)
    $demandesAchat = DemandeServiceAchat::with([
        'Demande.Utilisateur.Departement',
        'Fournisseur'
    ])->whereHas('Demande', function($query) {
        $query->whereIn('statut', [3, 4, 5, 6,7]); // Demandes avec PDF générés
    })->whereNotNull('pdf_path')->get();

    $data = [];
    foreach ($demandesAchat as $demande) {
        // Vérification de l'existence du PDF
        $pdfExists = false;
        if ($demande->pdf_path) {
            $pdfExists = Storage::disk('public')->exists($demande->pdf_path);
            if (!$pdfExists) {
                $fullPath = storage_path('app/public/' . $demande->pdf_path);
                $pdfExists = file_exists($fullPath);
            }
        }

        if ($pdfExists && $demande->Demande && $demande->Demande->Utilisateur) {
            $data[] = [
                'demande_id' => $demande->Demande->id,
                'demande_service_achat_id' => $demande->id,
                'titre' => $demande->Demande->titre,
                'description' => $demande->Demande->description_besoins,
                'statut' => $demande->Demande->statut,
                'user_nom' => $demande->Demande->Utilisateur->nom,
                'user_prenom' => $demande->Demande->Utilisateur->prenom,
                'departement_nom' => $demande->Demande->Utilisateur->Departement->name ?? 'Non défini',
                'pdf_info' => [
                    'id' => $demande->id,
                    'pdf_path' => asset('storage/' . $demande->pdf_path),
                    'nom' => basename($demande->pdf_path),
                ],
                'produit_info' => [
                    'nom_produit' => $demande->nom_produit,
                    'fournisseur' => $demande->nom_fournisseur,
                    'quantite' => $demande->quantite,
                    'montant' => $demande->montant,
                ]
            ];
        }
    }

    return view('service_achat.pdf_view', compact('data'));
}

public function exportBandeCommande($id)
{
    try {
        // Récupérer la demande avec toutes les relations nécessaires
        $demande = Demande::with([
            'Utilisateur.Departement',
            'DemandeServiceAchat.Fournisseur'
        ])->findOrFail($id);
        
        // Vérifier que la demande a le statut 4 (confirmée par directeur)
        if ($demande->statut != 4) {
            return redirect()->back()->with('error', 'Cette demande n\'est pas prête pour l\'export de la bande de commande.');
        }
        
        // Générer le PDF de la bande de commande
        $pdf = PDF::loadView('pdf.bande_commande', [
            'demande' => $demande
        ]);
        
        // Mettre à jour le statut de la demande à 5 (en attente de réception)
        $demande->statut = 5;
        $demande->save();
        
        // Retourner le PDF en téléchargement
        return $pdf->download('bande_de_commande_' . $demande->id . '.pdf');
        
    } catch (\Exception $e) {
        \Log::error('Error exporting bande de commande: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Une erreur est survenue lors de l\'export de la bande de commande.');
    }
}
};






