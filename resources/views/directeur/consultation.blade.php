@extends('layouts.master_directeur')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Consultation des Demandes</h1>

    <!-- Filter Controls -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary">Filtres</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('directeur.consultation-demandes') }}">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="departement" class="form-label">Département</label>
                        <select name="departement" id="departement" class="form-control">
                            <option value="">Tous les départements</option>
                            @foreach($departements as $departement)
                                <option value="{{ $departement->id }}" {{ request('departement') == $departement->id ? 'selected' : '' }}>
                                    {{ $departement->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="search" class="form-label">Recherche</label>
                        <input type="text" name="search" id="search" class="form-control" placeholder="Rechercher..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-flex">
                            <button type="submit" class="btn btn-primary mr-2">
                                <i class="fas fa-filter"></i> Filtrer
                            </button>
                            <a href="{{ route('directeur.consultation-demandes') }}" class="btn btn-secondary">
                                <i class="fas fa-undo"></i> Réinitialiser
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Liste des Demandes</h6>
        </div>
        <div class="card-body">
            @if(count($data) > 0)
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr class="bg-light">
                            <th>N° Demande</th>
                            <th>Demandeur</th>
                            <th>Département</th>
                            <th>Responsable</th>
                            <th>Service Achat</th>
                            <th>Produit</th>
                            <th>Fournisseur</th>
                            <th>Montant</th>
                            <th>Justif</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                            @foreach($data as $item)
                            <tr>
                                <td>{{ $item['demande_id'] }}</td>
                                <td>{{ $item['user_nom'] }} {{ $item['user_prenom'] }}</td>
                                <td>{{ $item['departement_nom'] }}</td>
                                <td class="text-dark">{{ $item['responsable_departement'] }}</td>
                                <td>{{ $item['service_achat_approbateur'] }}</td>
                                <td>{{ $item['produit_info']['nom_produit'] }}</td>
                                <td>{{ $item['produit_info']['fournisseur'] }}</td>
                                <td>{{ number_format($item['produit_info']['montant'], 2) }} €</td>
                            
                            <td>
                                @if($item['pdf_info'])
                                <div class="btn-group" role="group">
                                    <a href="{{ $item['pdf_info']['pdf_path'] }}" 
                                       target="_blank" 
                                       class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> Voir
                                    </a>
                                    <a href="{{ route('directeur.demande.download', $item['pdf_info']['id']) }}"
                                       class="btn btn-sm btn-secondary">
                                        <i class="fas fa-download"></i> Télécharger
                                    </a>
                                </div>
                                @else
                                <span class="badge badge-warning">PDF indisponible</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('directeur.confirme', ['id' => $item['demande_id']]) }}" method="POST">
                                    @csrf
                                     <button class="btn btn-success">Confirmer</button>

                                </form>
                                   
                                    <a href="" class="btn btn-warning">Retour</a>
                                    
                                    <a href="" class="btn btn-danger">Annuler</a>
                                 
                            </td>
                        </tr>
                            @endforeach
                            <!-- Détails supplémentaires -->
    
                        @else
                            
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-info-circle"></i>
                                        <strong>Aucune demande trouvée</strong>
                                        <br>
                                        <small>Il n'y a actuellement aucune demande d'achat à consulter.</small>
                                    </div>
                               
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
@endsection

@section('scripts')
<!-- DataTables -->
<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/French.json"
            },
            "order": [[0, "desc"]]
        });
    });
</script>
@endsection

@section('styles')
<!-- DataTables -->
<link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
<style>
    .card-header {
        border-radius: 0.35rem 0.35rem 0 0 !important;
    }
    .table th {
        font-weight: 600;
    }
    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
        line-height: 1.5;
    }
</style>
@endsection