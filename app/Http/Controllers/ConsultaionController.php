<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Demande;
use App\Models\Fournisseur;
use Illuminate\Support\Facades\DB;
use App\Models\Departement;

class ConsultaionController extends Controller
{
    public function ConsultationShow(Request $request){
        // L'employé ne voit que ses propres demandes
        $query = Demande::with(['DemandeServiceAchat', 'Reception'])
                       ->where('user_id', auth()->user()->id);

        // Recherche par titre ou description
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titre', 'LIKE', "%{$search}%")
                  ->orWhere('description_besoins', 'LIKE', "%{$search}%");
            });
        }

        // Filtre par statut
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('statut', $request->status);
        }

        // Tri par date
        $sortOrder = $request->get('sort', 'desc'); // desc par défaut (plus récent en premier)
        if ($request->filled('sort')) {
            $query->orderBy('date_demande', $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $demandes = $query->get();

        return view('employee.employee_consultation', compact('demandes'));
    }

    public function ResponsableEtatDemandes(Request $request)
    {
        // Le responsable ne voit que les demandes de son département
        $userDepartmentId = auth()->user()->dep_id;

        // Base query for statistics (all demands, no pagination)
        $statsQuery = Demande::whereHas('Utilisateur', function($query) use ($userDepartmentId) {
            $query->where('dep_id', $userDepartmentId);
        });

        // Apply search filter to stats query
        if ($request->filled('search')) {
            $search = $request->search;
            $statsQuery->where(function($q) use ($search) {
                $q->where('titre', 'LIKE', "%{$search}%")
                  ->orWhere('description_besoins', 'LIKE', "%{$search}%")
                  ->orWhereHas('Utilisateur', function($userQuery) use ($search) {
                      $userQuery->where('nom', 'LIKE', "%{$search}%")
                               ->orWhere('prenom', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Compute statistics
        $stats = [
            'pending' => (clone $statsQuery)->where('statut', 1)->count(),
            'approved_by_responsable' => (clone $statsQuery)->where('statut', 2)->count(),
            'launched' => (clone $statsQuery)->where('statut', 3)->count(),
            'approved_by_director' => (clone $statsQuery)->where('statut', 4)->count(),
            'received' => (clone $statsQuery)->where('statut', 5)->count(),
            'total_reception' => (clone $statsQuery)->where('statut', 6)->count(),
            'closed' => (clone $statsQuery)->where('statut', 7)->count(),
            'to_modify' => (clone $statsQuery)->where('statut', 0)->count(),
            'rejected' => (clone $statsQuery)->where('statut', -1)->count(),
        ];
        $total = $statsQuery->count();

        // Query for paginated demands
        $query = Demande::with(['Utilisateur', 'DemandeServiceAchat', 'Reception'])
            ->whereHas('Utilisateur', function($query) use ($userDepartmentId) {
                $query->where('dep_id', $userDepartmentId);
            });

        // Apply status filter for paginated results
        if ($request->filled('status') && $request->status !== 'all') {
            $validStatuses = [-1, 0, 1, 2, 3, 4, 5, 6, 7];
            $status = $request->status;
            if (in_array($status, $validStatuses, true)) {
                $query->where('statut', $status);
            }
        }

        // Apply search filter for paginated results
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titre', 'LIKE', "%{$search}%")
                  ->orWhere('description_besoins', 'LIKE', "%{$search}%")
                  ->orWhereHas('Utilisateur', function($userQuery) use ($search) {
                      $userQuery->where('nom', 'LIKE', "%{$search}%")
                               ->orWhere('prenom', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Sort paginated results
        $sortOrder = in_array(strtolower($request->input('sort', 'desc')), ['asc', 'desc']) ? strtolower($request->input('sort', 'desc')) : 'desc';
        $query->orderBy('date_demande', $sortOrder);

        // Paginate results
        $demandes = $query->paginate(5)->appends($request->except('page'));

        return view('responsable.responsable_etat_demandes', compact('demandes', 'stats', 'total'));
    }
     public function ServiceAchatEtatDemandes(Request $request)
    {
        try {
            // Base query for statistics (all demands, no pagination)
            $statsQuery = Demande::whereIn('statut', [2, 3, 4, 5, 6, 7]);

            // Apply search filter to stats query
            if ($request->filled('search')) {
                $search = $request->search;
                $statsQuery->where(function ($q) use ($search) {
                    $q->where('titre', 'LIKE', "%{$search}%")
                      ->orWhere('description_besoins', 'LIKE', "%{$search}%")
                      ->orWhereHas('Utilisateur', function ($userQuery) use ($search) {
                          $userQuery->where('nom', 'LIKE', "%{$search}%")
                                    ->orWhere('prenom', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('Utilisateur.Departement', function ($deptQuery) use ($search) {
                          $deptQuery->where('name', 'LIKE', "%{$search}%");
                      });
                });
            }

            // Compute statistics with a single grouped query
            $groupedCounts = $statsQuery->groupBy('statut')
                                        ->select('statut', DB::raw('count(*) as total'))
                                        ->get();

            $stats = [
                'all' => $groupedCounts->sum('total'),
            ];

            foreach ([2, 3, 4, 5, 6, 7] as $status) {
                $stats[$status] = $groupedCounts->firstWhere('statut', $status)?->total ?? 0;
            }

            // Query for paginated demands
            $query = Demande::with(['Utilisateur.Departement', 'Cloture'])
                           ->whereIn('statut', [2, 3, 4, 5, 6, 7]);

            // Apply status filter for paginated results
            if ($request->filled('status') && $request->status !== 'all') {
                $statusMap = [
                    'accepte_respo' => 2,
                    'lance_achat' => 3,
                    'accepte_directeur' => 4,
                    'au_cours_de_reception' => 5,
                    'receptionne' => 6,
                    'cloture' => 7,
                ];
                $status = $request->status;
                if (isset($statusMap[$status])) {
                    $query->where('statut', $statusMap[$status]);
                }
            }

            // Apply search filter for paginated results
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('titre', 'LIKE', "%{$search}%")
                      ->orWhere('description_besoins', 'LIKE', "%{$search}%")
                      ->orWhereHas('Utilisateur', function ($userQuery) use ($search) {
                          $userQuery->where('nom', 'LIKE', "%{$search}%")
                                    ->orWhere('prenom', 'LIKE', "%{$search}%");
                      })
                      ->orWhereHas('Utilisateur.Departement', function ($deptQuery) use ($search) {
                          $deptQuery->where('name', 'LIKE', "%{$search}%");
                      });
                });
            }

            // Sort paginated results
            $sortOrder = in_array(strtolower($request->input('sort', 'desc')), ['asc', 'desc']) ? strtolower($request->input('sort', 'desc')) : 'desc';
            $query->orderBy('created_at', $sortOrder);

            // Paginate results
            $demandes = $query->paginate(20)->appends($request->except('page'));

            return view('service_achat.service_achat_etat_demandes', compact('demandes', 'stats'));
        } catch (\Exception $e) {
            return back()->with('error', 'Une erreur est survenue : ' . $e->getMessage());
        }
    }

   public function ServiceAchatBandeCommande(Request $request){
       // Le service d'achat voit toutes les demandes confirmées par le directeur (statut 4)
       $query = Demande::with(['Utilisateur.Departement', 'DemandeServiceAchat.Fournisseur'])
                      ->where('statut', 4);

       // Filtre par département
       if ($request->filled('departement') && $request->departement !== 'all') {
           $query->whereHas('Utilisateur', function($q) use ($request) {
               $q->where('dep_id', $request->departement);
           });
       }

       // Filtre par recherche (titre ou description)
       if ($request->filled('search')) {
           $search = $request->search;
           $query->where(function($q) use ($search) {
               $q->where('titre', 'LIKE', "%{$search}%")
                 ->orWhere('description_besoins', 'LIKE', "%{$search}%")
                 ->orWhereHas('Utilisateur', function($userQuery) use ($search) {
                     $userQuery->where('nom', 'LIKE', "%{$search}%")
                              ->orWhere('prenom', 'LIKE', "%{$search}%");
                 });
           });
       }

       $demandes = $query->orderBy('created_at', 'desc')->paginate(6)->appends($request->except('page'));
       
       // Récupérer tous les départements pour le filtre
       $departements = Departement::all();

       return view('service_achat.bande_commande', compact('demandes', 'departements'));
   }



   public function ConsultationShowAchat(Request $request)
    {
        // Fetch departments and suppliers
        $departements = Departement::all();
        $fournisseurs = Fournisseur::all();

        // Build the query
        $query = Demande::with(['utilisateur', 'utilisateur.departement'])
            ->where('statut', 2); // Only demands with statut = 2

        // Filter by departement
        if ($request->filled('departement') && $request->departement !== 'all') {
            $query->whereHas('utilisateur', function ($q) use ($request) {
                $q->where('dep_id', $request->departement);
            });
        }

        // Filter by search term
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('titre', 'like', '%' . $search . '%')
                  ->orWhere('description_besoins', 'like', '%' . $search . '%')
                  ->orWhereHas('utilisateur', function ($userQuery) use ($search) {
                      $userQuery->where('nom', 'like', '%' . $search . '%')
                                ->orWhere('prenom', 'like', '%' . $search . '%');
                  });
            });
        }

        // Paginate the results
        $demandes = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends($request->query());

        return view('service_achat.consultation_service_achat', compact('demandes', 'fournisseurs', 'departements'));
    }

    public function ConsultationResponsable(Request $request)
{
    $query = Demande::whereHas('Utilisateur', function($q) {
            $q->where('dep_id', auth()->user()->dep_id);
        })
        ->where('statut', 1)
        ->with('Utilisateur');

    // Recherche par titre, description ou nom d'employé
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('titre', 'LIKE', "%{$search}%")
              ->orWhere('description_besoins', 'LIKE', "%{$search}%")
              ->orWhereHas('Utilisateur', function($userQuery) use ($search) {
                  $userQuery->where('nom', 'LIKE', "%{$search}%")
                           ->orWhere('prenom', 'LIKE', "%{$search}%");
              });
        });
    }

    // Le responsable ne voit que les demandes avec statut 1 (en attente de validation)

    // Tri par date
    $sortOrder = $request->get('sort', 'desc');
    $query->orderBy('date_demande', $sortOrder);

    $demandes = $query->get();

    return view('responsable.responsable_consultation', compact('demandes'));
}
     public function Resp_Validate(Demande $demande){
        $demande->update(['statut' =>2]);

        return back()->with('success', 'Demande validée avec succès ! Elle a été transmise au service d\'achat.');
     }

     public function Resp_Retour_Show(Request $request){
        // Validation du message
        $request->validate([
            'message' => 'required|string|max:500',
            'id' => 'required|exists:demandes,id'
        ]);

        $demande = Demande::find($request->id);

        if (!$demande) {
            return redirect()->route('responsable_consultation')
                           ->with('error', 'Demande introuvable.');
        }

        // Enregistrer le message de modification et changer le statut
        $demande->message = $request->input('message');
        $demande->statut = 0; // Retour à l'employé pour modification
        $demande->save();

        return redirect()->route('responsable_consultation')
                       ->with('success', 'Message de modification envoyé à l\'employé avec succès.');
     }

     public function Resp_Retour(Demande $demande){
        $demande->update(['statut'=>0]);
        return back();
     }
     public function ConsultationComptable(Request $request) {
    $query = Demande::with(['Utilisateur.Departement', 'DemandeServiceAchat', 'Reception'])
                    ->whereIn('statut', [5, 6]);

    // Filtre par département
    if ($request->filled('departement') && $request->departement !== 'all') {
        $query->whereHas('Utilisateur', function($q) use ($request) {
            $q->where('dep_id', $request->departement);
        });
    }

    // Filtre par nom d'employé
    if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('Utilisateur', function($userQuery) use ($search) {
            $userQuery->where('nom', 'LIKE', "%{$search}%")
                     ->orWhere('prenom', 'LIKE', "%{$search}%");
        });
    }

    // Tri par date (newest/oldest)
    $sortOrder = $request->get('sort', 'desc'); // desc par défaut (plus récent en premier)
    $query->orderBy('created_at', $sortOrder);

    $demandes = $query->paginate(10)->appends($request->except('page'));
    
    // Récupérer tous les départements pour le filtre
    $departements = Departement::all();

    return view('comptable.consultation', compact('demandes', 'departements'));
}




}
