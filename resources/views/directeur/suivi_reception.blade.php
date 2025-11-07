@extends('layouts.master_directeur')

@section('title', 'Suivi de Réception - ProcureFlow')

@section('styles')
<style>
    body {}
    .reception-container {
          min-height: 100vh;
        position: relative;
        overflow: hidden;
        padding-top: 100px;

    }
    .reception-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    background-image: url("{{ asset('images/background.png') }}");
    animation: backgroundZoom 30s ease-in-out infinite both;
    
    
    
    
background-size: cover; /* or contain, based on your needs */
    background-position: center;
    background-repeat: no-repeat;}


    @keyframes backgroundZoom {
    0%, 100% {
        transform: scale(1);
        opacity: 0.9;
    }
    50% {
        transform: scale(1.15);
        opacity: 1;
    }
}

    .page-header {
        text-align: center;
        margin-bottom: 2rem;
        position: relative;
        padding: 1rem;
        z-index: 1;
    }

    .page-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #ffffff, #ffffff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
        line-height: 1.2;
        
    }

    .page-subtitle {
        font-family: 'Inter', sans-serif;
        color: #ffffff;
        font-size: 1.1rem;
        font-weight: 400;
        letter-spacing: -0.01em;
        max-width: 600px;
        margin: 0 auto;
    }
    .page-subtitle::selection{
        background: rgb(255, 255, 255);
        color: #ff0000;
        text-shadow: 0 0 5px rgba(255, 0, 0, 0.5);
        font-family: Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif;
 
    }
    .page-title::selection{
        background: rgb(255, 255, 255);
        color: #ff0000;
        text-shadow: 0 0 5px rgba(255, 0, 0, 0.5);
        font-family: Impact, Haettenschweiler, 'Arial Narrow Bold', sans-serif;
 
    }

    .filter-section {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        z-index: 1;
    }

    .filter-form {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .filter-select {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        border: 1px solid #e1e5e9;
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        background: white;
        width: 200px;
    }

    .filter-select:focus {
        outline: none;
        border-color: #ff9d00;
        box-shadow: 0 0 0 3px rgba(255, 157, 0, 0.1);
    }

    .filter-btn {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
        color: white;
        border: none;
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
    }

    .filter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .stats-card {
          backdrop-filter: blur(5px) saturate(200%);
    -webkit-backdrop-filter: blur(5px) saturate(200%);
    background-color: rgba(255, 255, 255, 0.83);
        border-radius: 20px;
        box-shadow:
            0 16px 32px rgba(0, 0, 0, 0.1),
            0 8px 16px rgba(0, 0, 0, 0.05),
            inset 0 1px 0 rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.2);
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
        padding: 1.5rem;
        z-index: 1;
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #ff9d00, #ff6b35, #ff9d00);
        background-size: 200% 100%;
        animation: shimmer 3s ease-in-out infinite;
        z-index: -1;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
    }

    .stat-item {
        text-align: center;
        padding: 1rem;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.75rem;
        font-size: 1.25rem;
        color: white;
    }

    .stat-icon-primary {
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
    }

    .stat-icon-success {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
    }

    .stat-icon-warning {
        background: linear-gradient(135deg, #f39c12, #e67e22);
    }

    .stat-icon-info {
        background: linear-gradient(135deg, #3498db, #2980b9);
    }

    .stat-label {
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 0.25rem;
    }

    .stat-value {
        font-family: 'Playfair Display', sans-serif;
        font-size: 1.5rem;
        font-weight: 800;
        color: #2c3e50;
        margin-bottom: 0;
    }

    .table-card {
             backdrop-filter: blur(25px) saturate(200%);
    -webkit-backdrop-filter: blur(25px) saturate(200%);
    background: rgba(255, 255, 255, 0.643);
        border-radius: 20px;
        box-shadow:
            0 16px 32px rgba(0, 0, 0, 0.1),
            0 8px 16px rgba(0, 0, 0, 0.05),
            inset 0 1px 0 rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.2);
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
        animation: slideInUp 0.8s ease-out;
        width: 100%;
        z-index: 1;
    }

    .table-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ff0000, #ff0000, #ff9d00);
        background-size: 200% 100%;
        animation: shimmer 3s ease-in-out infinite;
        z-index: -1;
    }

    .table-header {
        padding: 1.5rem;
        border-bottom: 1px solid rgba(255, 0, 0, 0.05);
           backdrop-filter: blur(25px) saturate(186%);
    -webkit-backdrop-filter: blur(25px) saturate(186%);

    }

    .table-title {
        font-family: 'Poppins', sans-serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .table-subtitle {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 0.95rem;
        margin-top: 0.25rem;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-table th {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #ffffff;
        background: rgba(255, 157, 0, 0.1);
        padding: 1rem 1.25rem;
        text-align: left;
        border-bottom: 2px solid #ff9d00;
    }

    .modern-table td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        vertical-align: middle;
        position: relative;
        z-index: 1;
    }

    .modern-table tr:last-child td {
        border-bottom: none;
    }

    .modern-table tr:hover td {
        background: rgba(255, 255, 255, 0.661);
        
    }

    .modern-table tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255, 0, 0, 0.362);
        transition: all 0.3s ease;
    }

    .demande-id {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        color: #ff0000;
        font-size: 1.1rem;
    }

    .demande-title {
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ff0000;
    }

    .user-name {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0;
    }

    .user-role {
        font-family: 'Inter', sans-serif;
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 0;
    }

    .product-name {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
    }

    .amount {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        color: #27ae60;
        font-size: 1.1rem;
    }

    .progress-container {
        min-width: 150px;
    }

    .progress-label {
        font-family: 'Poppins', sans-serif;
        font-size: 0.85rem;
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 0.5rem;
        text-align: center;
    }

    .progress-bar-container {
        height: 10px;
        background: #e9ecef;
        border-radius: 5px;
        overflow: hidden;
        margin-bottom: 0.5rem;
    }

    .progress-bar {
        height: 100%;
        border-radius: 5px;
        transition: width 0.3s ease;
    }

    .progress-bar-success {
        background: linear-gradient(90deg, #27ae60, #2ecc71);
    }

    .progress-bar-warning {
        background: linear-gradient(90deg, #f39c12, #e67e22);
    }

    .progress-bar-danger {
        background: linear-gradient(90deg, #e74c3c, #c0392b);
    }

    .progress-bar-secondary {
        background: linear-gradient(90deg, #95a5a6, #7f8c8d);
    }

    .status-badge {
        display: inline-block;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.8rem;
        font-weight: 600;
        text-align: center;
        white-space: nowrap;
    }

    .status-badge-success {
        background: rgba(39, 174, 96, 0.15);
        color: #27ae60;
        border: 1px solid rgba(39, 174, 96, 0.3);
    }

    .status-badge-warning {
        background: rgba(243, 156, 18, 0.15);
        color: #f39c12;
        border: 1px solid rgba(243, 156, 18, 0.3);
    }

    .status-badge-info {
        background: rgba(52, 152, 219, 0.15);
        color: #3498db;
        border: 1px solid rgba(52, 152, 219, 0.3);
    }

    .status-badge-secondary {
        background: rgba(149, 165, 166, 0.15);
        color: #95a5a6;
        border: 1px solid rgba(149, 165, 166, 0.3);
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        position: relative;
        z-index: 2;
    }

    .action-btn-primary {
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
        color: white;
    }

    .action-btn-success {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .action-btn:active {
        transform: translateY(0);
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        position: relative;
        z-index: 1;
    }

    .empty-icon {
        font-size: 3rem;
        color: #e9ecef;
        margin-bottom: 1.5rem;
    }

    .empty-title {
        font-family: 'Poppins', sans-serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: #6c757d;
        margin-bottom: 1rem;
    }

    .empty-message {
        font-family: 'Inter', sans-serif;
        color: #adb5bd;
        max-width: 500px;
        margin: 0 auto 1.5rem;
    }

    .pagination-container {
        display: flex;
        justify-content: center;
        margin: 3rem 0;
        position: relative;
        
        z-index: 1;
    }

    .pagination {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        background: rgba(255, 255, 255, 0.714);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 1rem 1.5rem;
        box-shadow: 
            0 8px 32px rgba(0, 0, 0, 0.1),
            0 4px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.3);
        list-style: none;
    }

    .pagination li {
        display: inline-block;
       
    }

    .pagination a,
    .pagination span {
         
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        color: #2c3e50;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .pagination a:hover {
        background: linear-gradient(135deg, rgba(255, 157, 0, 0.1), rgba(255, 107, 53, 0.1));
        color: #ff0000;
        transform: translateY(-2px);
    }

    .pagination .active span {
        background: linear-gradient(135deg, #ff0000, #ff4400);
        color: white;
        box-shadow: 0 4px 12px rgba(255, 157, 0, 0.3);
    }

    .pagination .disabled span {
        color: #bdc3c7;
        cursor: not-allowed;
    }

    .pagination .page-item:first-child a,
    .pagination .page-item:last-child a {
        width: auto;
        padding: 0 1rem;
        border-radius: 12px;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes shimmer {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    @media (max-width: 768px) {
        .reception-container {
            padding-top: 80px;
        }

        .page-title {
            font-size: 2rem;
        }

        .stats-grid {
            grid-template-columns: 1fr 1fr;
        }

        .table-card {
            border-radius: 16px;
        }

        .table-header {
            padding: 1rem;
        }

        .table-title {
            font-size: 1.25rem;
        }

        .modern-table th,
        .modern-table td {
            padding: 0.75rem 1rem;
            
        }

        .user-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }

        .progress-container {
            min-width: 120px;
        }

        

    @media (max-width: 576px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .page-title {
            font-size: 1.75rem;
        }

        .table-title {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="reception-container">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-truck me-3"></i>Suivi de Réception
            </h1>
            <p class="page-subtitle">
                Suivez l'état des réceptions des demandes d'achat confirmées par le directeur
            </p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        
        @if($demandes->count() > 0)
            <div class="table-card">
                <div class="table-header">
                    <h2 class="table-title">
                        <i class="fas fa-list"></i>
                        Demandes en Cours de Réception
                    </h2>
                    <p class="table-subtitle">
                        {{ $demandes->total() }} demande(s) trouvée(s)
                    </p>
                </div>
                <div class="table-responsive">
                    <table class="modern-table">
                        <thead style="background: #ff7070 !important;
background: linear-gradient(90deg, rgb(182, 19, 19) 0%, rgb(255, 139, 139) 50%, rgb(182, 19, 19) )!important;    ">
                            <tr>
                                <th><i class="fas fa-hashtag me-1"></i> Demande</th>
                                <th><i class="fas fa-user me-1"></i> Demandeur</th>
                                <th><i class="fas fa-building me-1"></i> Département</th>
                                <th><i class="fas fa-box me-1"></i> Produit</th>
                                <th><i class="fas fa-truck me-1"></i> Fournisseur</th>
                                <th class="text-center"><i class="fas fa-sort-numeric-up me-1"></i> Quantité</th>
                                <th class="text-end"><i class="fas fa-dollar-sign me-1 "></i> Montant</th>
                                <th class="text-end"><i class="fas fa-calendar-alt me-1"></i> Date</th>        
                                <th class="text-center"><i class="fas fa-chart-pie me-1"></i> État</th>
                                <th class="text-center"><i class="fas fa-cogs me-1"></i> Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($demandes as $demande)
                            @php
                                $achat = $demande->DemandeServiceAchat;
                                $reception = $demande->Reception;
                                $quantiteRecue = $reception ? $reception->quantite_recue : 0;
                                $quantiteTotale = $achat ? $achat->quantite : 1;
                                $pourcentage = $quantiteTotale > 0 ? intval(($quantiteRecue * 100) / $quantiteTotale) : 0;
                            @endphp
                            <tr>
                                <td>
                                    <div class="demande-id">#{{ $demande->id }}</div>
                                    <div class="demande-title">{{ $demande->titre }}</div>
                                </td>
                                <td>
                                    <div class="user-info">
                                        <img src="{{ $demande->Utilisateur->profile_photo ? asset('storage/' . $demande->Utilisateur->profile_photo) : asset('images/default-avatar.png') }}"
                                             alt="Profile" class="user-avatar">
                                        <div>
                                            <div class="user-name">{{ $demande->Utilisateur->nom }} {{ $demande->Utilisateur->prenom }}</div>
                                            <div class="user-role">Employé</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span>{{ $demande->Utilisateur->Departement->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <div class="product-name">{{ $achat->nom_produit ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    <span>{{ $achat->Fournisseur->nom ?? $achat->nom_fournisseur ?? 'N/A' }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="font-weight-bold">{{ $quantiteTotale }}</div>
                                </td>
                                <td class="text-end">
                                    <div class="amount">{{ number_format($achat->montant ?? 0, 2, ',', ' ') }} DHS</div>
                                </td>
                                <td class="text-end">{{ \Carbon\Carbon::parse($demande->date_demande)->format('d/m/Y') }}</td>

                                <td class="text-center">
                                    @if($demande->statut == 7)
                                        <span class="status-badge status-badge-success">
                                            <i class="fas fa-check-circle me-1"></i> Clôturé
                                        </span>
                                        <div class="small text-muted mt-1">
                                            {{ $demande->Cloture ? $demande->Cloture->date_cloture->format('d/m/Y') : '' }}
                                        </div>
                                    @elseif($demande->statut == 5)
                                        @if($reception && $reception->recetion_finale == 1)
                                            <span class="status-badge status-badge-success">
                                                <i class="fas fa-check me-1"></i> 100% Reçu
                                            </span>
                                            <div class="small text-muted mt-1">En attente de clôture</div>
                                        @else
                                            <div class="progress-container">
                                                <div class="progress-label">{{ $pourcentage }}%</div>
                                                <div class="progress-bar-container">
                                                    <div class="progress-bar 
                                                        @if($pourcentage == 0) progress-bar-secondary
                                                        @elseif($pourcentage < 50) progress-bar-danger
                                                        @elseif($pourcentage < 100) progress-bar-warning
                                                        @else progress-bar-success @endif" 
                                                        style="width: {{ $pourcentage }}%">
                                                    </div>
                                                </div>
                                                <div class="small text-muted">
                                                    @if($pourcentage == 0)
                                                        En attente
                                                    @elseif($pourcentage < 100)
                                                        Réception partielle
                                                    @else
                                                        Réception complète
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @elseif($demande->statut == 4)
                                        <span class="status-badge status-badge-info">
                                            <i class="fas fa-check-circle me-1"></i> Accepté par directeur
                                        </span>
                                    @elseif($demande->statut == 3)
                                        <span class="status-badge status-badge-warning">
                                            <i class="fas fa-rocket me-1"></i> Lancé par service d'achat
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($demande->statut == 6 && $demande->Cloture)
                                        <a href="{{ route('directeur.download.zip.cloture', $demande->Cloture->id) }}"
                                           class="action-btn action-btn-primary">
                                            <i class="fas fa-download me-1"></i> ZIP
                                        </a>
                                    @elseif($demande->statut == 3)
                                        <form action="{{ route('directeur.confirme', ['id' => $demande->id]) }}" method="POST" class="d-inline" id="confirm-form-{{ $demande->id }}">
                                            @csrf
                                            <button type="submit" class="action-btn action-btn-success">
                                                <i class="fas fa-check me-1"></i> Confirmer
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted"> Confirmé</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="pagination-container">
                {{ $demandes->links('pagination::bootstrap-4') }}
            </div>
        @else
            <div class="table-card">
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3 class="empty-title">Aucune demande en cours de réception</h3>
                    <p class="empty-message">
                        Les demandes apparaîtront ici une fois qu'elles seront lancées par le service d'achat.
                    </p>
                </div>
            </div>
        @endif
    </div>
</div>

@section('scripts')
<script>
    // Ensure form submission works for all confirm buttons
    document.addEventListener('DOMContentLoaded', function() {
        // Add event listeners to all confirm forms using event delegation
        document.addEventListener('submit', function(e) {
            if (e.target && e.target.id && e.target.id.startsWith('confirm-form-')) {
                // Disable the submit button to prevent double submission
                const submitButton = e.target.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Confirmation...';
                }
            }
        });
    });
</script>
@endsection