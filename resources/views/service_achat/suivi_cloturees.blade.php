@extends('layouts.service_achat')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4><i class="fas fa-check-circle"></i> Suivi des Demandes Clôturées</h4>
                </div>
                <div class="card-body">
                    @if($demandesCloturees->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-success">
                                <tr>
                                    <th>N° Demande</th>
                                    <th>Titre</th>
                                    <th>Demandeur</th>
                                    <th>Département</th>
                                    <th>Produit</th>
                                    <th>Montant</th>
                                    <th>Date Clôture</th>
                                    <th>Téléchargements</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($demandesCloturees as $demande)
                                <tr>
                                    <td><span class="badge bg-success">{{ $demande->id }}</span></td>
                                    <td>{{ $demande->titre }}</td>
                                    <td>{{ $demande->Utilisateur->nom }} {{ $demande->Utilisateur->prenom }}</td>
                                    <td>{{ $demande->Utilisateur->Departement->name ?? 'N/A' }}</td>
                                    <td>{{ $demande->DemandeServiceAchat->nom_produit ?? 'N/A' }}</td>
                                    <td>{{ number_format($demande->DemandeServiceAchat->montant ?? 0, 2, ',', ' ') }} DHS</td>
                                    <td>{{ $demande->Cloture ? $demande->Cloture->date_cloture->format('d/m/Y') : 'N/A' }}</td>
                                    <td>
                                        @if($demande->Cloture)
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('service_achat.download.zip.cloture', $demande->Cloture->id) }}"
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-download"></i> ZIP Complet
                                            </a>
                                            @if($demande->Cloture->rapport_pdf_path)
                                            <a href="{{ route('service_achat.download.rapport.cloture', $demande->Cloture->id) }}"
                                               class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-file-pdf"></i> Rapport
                                            </a>
                                            @endif
                                        </div>
                                        @else
                                        <span class="badge bg-warning">Clôture indisponible</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle"></i> Aucune demande clôturée pour le moment.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection