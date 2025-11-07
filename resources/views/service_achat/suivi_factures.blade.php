

@extends('layouts.service_achat')

@section('title', 'Suivi des Factures - Service Achat')

@section('styles')
<style>
    body{
        
    }
    .suivi-page {
        min-height: 100vh;
        background: linear-gradient(135deg, #ff3e3e 0%, #ff0000 100%);
        padding: 100px 0 2rem;
        position: relative;
        overflow: hidden;
        width: 100%;
    }

    .page-header {
        text-align: center;
        padding: 2rem 0 3rem;
        position: relative;
        z-index: 2;
        width: 100%;
    }

    .page-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .page-subtitle {
        font-family: 'Inter', sans-serif;
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.1rem;
        font-weight: 400;
    }

    .stats-section {
        padding: 0 2rem 2rem;
        position: relative;
        z-index: 2;
        width: 100%;
    }

    .stats-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        text-align: center;
        max-width: 300px;
        margin: 0 auto;
    }

    .stats-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #ff0000, #cc0000);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: white;
        font-size: 1.5rem;
    }

    .stats-number {
        font-family: 'Poppins', sans-serif;
        font-size: 2.5rem;
        font-weight: 800;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .stats-label {
        font-family: 'Inter', sans-serif;
        font-size: 1rem;
        color: #6c757d;
        font-weight: 500;
    }

    .factures-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 1.5rem;
        padding: 0 2rem;
        position: relative;
        z-index: 2;
        width: 100%;
    }

    .facture-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .facture-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .card-header-modern {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.5rem;
    }

    .product-info {
        flex: 1;
    }

    .product-name {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1.2rem;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .product-id {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        color: #6c757d;
        background: rgba(255, 0, 0, 0.1);
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        display: inline-block;
        border: 1px solid rgba(255, 0, 0, 0.2);
    }

    .montant-badge {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1.1rem;
        color: #ff0000;
        background: rgba(255, 0, 0, 0.1);
        padding: 0.75rem 1rem;
        border-radius: 12px;
        border: 1px solid rgba(255, 0, 0, 0.2);
        text-align: center;
        min-width: 100px;
    }

    .card-body-modern {
        margin-bottom: 1.5rem;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding: 0.75rem;
        background: rgba(0, 0, 0, 0.02);
        border-radius: 8px;
    }

    .info-label {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        color: #6c757d;
        font-weight: 500;
        display: flex;
        align-items: center;
    }

    .info-label i {
        margin-right: 0.5rem;
        color: #ff0000;
        width: 16px;
    }

    .info-value {
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        color: #2c3e50;
        font-weight: 600;
    }

    .fournisseur-badge {
        background: rgba(255, 0, 0, 0.1);
        color: #ff0000;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        border: 1px solid rgba(255, 0, 0, 0.2);
    }

    .quantite-badge {
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        border: 1px solid rgba(108, 117, 125, 0.2);
    }

    .reception-section {
        background: rgba(0, 0, 0, 0.02);
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 1rem;
    }

    .reception-header {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
    }

    .reception-header i {
        margin-right: 0.5rem;
        color: #ff0000;
    }

    .progress-modern {
        height: 12px;
        background: rgba(0, 0, 0, 0.1);
        border-radius: 6px;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .progress-bar-modern {
        height: 100%;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .progress-text {
        font-family: 'Inter', sans-serif;
        font-size: 0.8rem;
        font-weight: 600;
        text-align: center;
        margin-bottom: 1rem;
        color: #2c3e50;
    }

    .reception-btn {
        width: 100%;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .reception-btn-primary {
        background: linear-gradient(135deg, #ff0000, #cc0000);
        color: white;
        box-shadow: 0 4px 12px rgba(255, 0, 0, 0.3);
    }

    .reception-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(255, 0, 0, 0.4);
    }

    .reception-btn-success {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        cursor: not-allowed;
    }
     .reception-btn-dark {
        background: linear-gradient(135deg, #9200d6, #680068);
        color: white;
        cursor: not-allowed;
    }

    .reception-status {
        font-family: 'Inter', sans-serif;
        font-size: 0.8rem;
        text-align: center;
        margin-top: 0.5rem;
        font-weight: 500;
    }

    .empty-state {
        text-align: center;
        padding: 6rem 2rem;
        color: rgba(255, 255, 255, 0.8);
        grid-column: 1 / -1;
    }

    .empty-icon {
        font-size: 5rem;
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 2rem;
    }

    .empty-title {
        font-family: 'Poppins', sans-serif;
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: white;
    }

    .empty-text {
        font-family: 'Inter', sans-serif;
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.8);
    }

    .modern-modal {
        border-radius: 20px;
        border: none;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        background: white;
    }

    .modal-header-modern {
        background: linear-gradient(135deg, #2c3e50, #34495e);
        color: white;
        padding: 1.5rem;
        border: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .modal-header-content {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .modal-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .modal-title-modern {
        font-family: 'Poppins', sans-serif;
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
    }

    .modal-subtitle-modern {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        margin: 0;
        opacity: 0.9;
    }

    .btn-close-modern {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        border-radius: 8px;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        cursor: pointer;
    }

    .btn-close-modern:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
    }

    .modal-body-modern {
        padding: 1.5rem;
        background: #f8f9fa;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding: 1rem;
        background: white;
        border-radius: 12px;
        border: 1px solid #e9ecef;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .info-label {
        font-family: 'Inter', sans-serif;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6c757d;
        text-transform: uppercase;
    }

    .info-value {
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        color: #2c3e50;
        font-weight: 500;
    }

    .modern-form {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        border: 1px solid #e9ecef;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .modern-label {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        font-weight: 600;
        color: #2c3e50;
    }

    .modern-input,
    .modern-textarea {
        padding: 0.75rem;
        border: 1px solid #e1e5e9;
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        background: white;
    }

    .modern-input:focus,
    .modern-textarea:focus {
        outline: none;
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255, 0, 0, 0.1);
    }

    .modal-footer-modern {
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid #e9ecef;
    }

    .btn-cancel {
        padding: 0.75rem 1.5rem;
        background: #f8f9fa;
        color: #6c757d;
        border: 1px solid #e1e5e9;
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
    }

    .btn-cancel:hover {
        background: #e9ecef;
        transform: translateY(-1px);
    }

    .btn-submit {
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #ff0000, #cc0000);
        color: white;
        border: none;
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 12px rgba(255, 0, 0, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(255, 0, 0, 0.4);
    }

    .btn-submit:disabled {
        background: #6c757d;
        cursor: not-allowed;
        box-shadow: none;
    }

    /* Pagination Styles */
    .pagination-container {
        display: flex;
        justify-content: center;
        margin: 3rem 0;
        position: relative;
        z-index: 2;
    }

    .pagination {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        background: rgba(255, 255, 255, 0.95);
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
        color: #ff6b35;
        transform: translateY(-2px);
    }

    .pagination .active span {
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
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

    .pagination .page-item:first-child a:hover,
    .pagination .page-item:last-child a:hover {
        background: linear-gradient(135deg, rgba(255, 157, 0, 0.1), rgba(255, 107, 53, 0.1));
    }

    @media (max-width: 768px) {
        .suivi-page {
            padding: 80px 0 2rem;
        }

        .page-title {
            font-size: 2rem;
        }

        .factures-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
            padding: 0 1rem;
        }

        .facture-card {
            padding: 1.5rem;
        }

        .card-header-modern {
            flex-direction: column;
            gap: 1rem;
            align-items: stretch;
        }

        .montant-badge {
            text-align: left;
        }

        .modal-dialog {
            margin: 1rem;
            max-width: calc(100% - 2rem) !important;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .modal-footer-modern {
            flex-direction: column;
        }

        .btn-cancel,
        .btn-submit {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div class="suivi-page">
    <div class="page-header">
        <h1 class="page-title">Suivi des Factures</h1>
        <p class="page-subtitle">Gérez et suivez les réceptions de marchandises</p>
    </div>

    <!-- Stats Section -->
    <div class="stats-section">
        <div class="stats-card">
            <div class="stats-icon">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div class="stats-number">{{ $totalAchats }}</div>
            <div class="stats-label">Factures Confirmées</div>
        </div>
    </div>

    <!-- Factures Grid -->
    @if($achats->count() > 0)
        <div class="factures-grid">
            @foreach($achats as $achat)
            <div class="facture-card">
                <div class="card-header-modern">
                    <div class="product-info">
                        <h3 class="product-name">{{ $achat->nom_produit ?? 'Produit non défini' }}</h3>
                        <span class="product-id">ID: #{{ $achat->id ?? 'N/A' }}</span>
                    </div>
                    <div class="montant-badge">
                        {{ number_format($achat->montant ?? 0, 2) }} DHS
                    </div>
                </div>

                <div class="card-body-modern">
                    <div class="info-row">
                        <span class="info-label">
                            <i class="fas fa-truck"></i>
                            Fournisseur
                        </span>
                        <span class="fournisseur-badge">{{ $achat->Fournisseur->nom ?? 'N/A' }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">
                            <i class="fas fa-user"></i>
                            Employé
                        </span>
                        <span class="info-value">{{ $achat->Demande->Utilisateur->nom ?? 'N/A' }} {{ $achat->Demande->Utilisateur->prenom ?? '' }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">
                            <i class="fas fa-building"></i>
                            Département
                        </span>
                        <span class="info-value">{{ $achat->Demande->Utilisateur->Departement->name ?? 'N/A' }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">
                            <i class="fas fa-sort-numeric-up"></i>
                            Quantité
                        </span>
                        <span class="quantite-badge">{{ $achat->quantite ?? 0 }}</span>
                    </div>
                </div>

                <!-- Reception Section -->
                @php
                    $quantiteRecue = $achat->Demande->Reception->quantite_recue ?? 0;
                    $quantiteTotale = $achat->quantite ?? 0;
                    $pourcentage = $quantiteTotale > 0 ? round(($quantiteRecue / $quantiteTotale) * 100) : 0;
                @endphp

                <div class="reception-section">
                    <div class="reception-header">
                        <i class="fas fa-box-open"></i>
                        État de Réception
                    </div>

                    <div class="progress-modern">
                        <div class="progress-bar-modern
                            @if($pourcentage == 0) bg-secondary
                            @elseif($pourcentage < 100) bg-warning
                            @else bg-success @endif"
                             style="width: {{ $pourcentage }}%">
                        </div>
                    </div>

                    <div class="progress-text">
                        {{ $quantiteRecue }}/{{ $quantiteTotale }} reçu ({{ $pourcentage }}%)
                    </div>

                    @if($achat->Demande->Reception && $achat->Demande->Reception->recetion_finale == 0)
                        @if($pourcentage < 100)
                            <button type="button"
                                    class="reception-btn reception-btn-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#receptionModal-{{ $achat->id }}">
                                <i class="fas fa-box-open"></i>
                                @if($pourcentage == 0) Commencer Réception @else Continuer Réception @endif
                            </button>
                            <div class="reception-status
                                @if($pourcentage == 0) text-muted
                                @else text-warning @endif">
                                @if($pourcentage == 0) En attente de réception
                                @else Réception partielle @endif
                            </div>
                        @else
                            <button type="button" class="reception-btn reception-btn-success" disabled>
                                <i class="fas fa-check-circle"></i>
                                Réception Terminée
                            </button>
                            <div class="reception-status text-success">
                                Réception complète ✅
                            </div>
                        @endif
                    @elseif($achat->Demande->statut == 7)
                        <button type="button" class="reception-btn reception-btn-dark" disabled>
                            <i class="fas fa-check-double"></i>
                            Cloturé
                        </button>
                        <div class="reception-status text-dark">
                           Achat clôturé    
                        </div>
                    @else
                        <button type="button" class="reception-btn reception-btn-success" disabled>
                            <i class="fas fa-check-double"></i>
                            Finalisé
                        </button>
                        <div class="reception-status text-success">
                            Réception globale finalisée
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pagination-container">
            {{ $achats->onEachSide(1)->links('pagination::bootstrap-4') }}
        </div>

        <!-- Modals Section -->
        @foreach($achats as $achat)
            @php
                $quantiteRecue = $achat->Demande->Reception->quantite_recue ?? 0;
                $quantiteTotale = $achat->quantite ?? 0;
                $pourcentage = $quantiteTotale > 0 ? round(($quantiteRecue / $quantiteTotale) * 100) : 0;
            @endphp
            <div class="modal fade" id="receptionModal-{{ $achat->id }}" tabindex="-1" aria-labelledby="receptionModalLabel-{{ $achat->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
                    <div class="modal-content modern-modal">
                        <!-- Header -->
                        <div class="modal-header-modern">
                            <div class="modal-header-content">
                                <div class="modal-icon">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <div class="modal-title-section">
                                    <h1 class="modal-title-modern" id="receptionModalLabel-{{ $achat->id }}">
                                        Réception de Marchandise
                                    </h1>
                                    <p class="modal-subtitle-modern">Enregistrer la réception des produits</p>
                                </div>
                            </div>
                            <button type="button" class="btn-close-modern" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <!-- Body -->
                        <div class="modal-body-modern">
                            <!-- Quick Info -->
                            <div class="info-grid">
                                <div class="info-item">
                                    <span class="info-label">Produit</span>
                                    <span class="info-value">{{ $achat->nom_produit ?? 'N/A' }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Commandé</span>
                                    <span class="info-value">{{ $quantiteTotale }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Déjà reçu</span>
                                    <span class="info-value">{{ $quantiteRecue }}</span>
                                </div>
                                <div class="info-item">
                                    <span class="info-label">Restant</span>
                                    <span class="info-value">{{ $quantiteTotale - $quantiteRecue }}</span>
                                </div>
                            </div>

                            <!-- Progress -->
                            <div class="progress-modern" style="margin-bottom: 1.5rem;">
                                <div class="progress-bar-modern {{ $pourcentage < 50 ? 'bg-info' : ($pourcentage < 100 ? 'bg-warning' : 'bg-success') }}" style="width: {{ $pourcentage }}%"></div>
                            </div>
                            <div class="progress-text">{{ $pourcentage }}%</div>

                            <!-- Form -->
                            <form class="modern-form" action="{{ route('reception.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="achat_id" value="{{ $achat->id ?? '' }}">
                                <input type="hidden" name="demande_id" value="{{ $achat->Demande->id ?? '' }}">

                                <div class="form-group">
                                    <label class="modern-label">Quantité reçue aujourd'hui</label>
                                    <input type="number" name="quantite_reception" class="modern-input" required min="0" max="{{ $quantiteTotale - $quantiteRecue }}" placeholder="Entrez la quantité reçue (max: {{ $quantiteTotale - $quantiteRecue }})">
                                </div>

                                <div class="form-group">
                                    <label class="modern-label">Commentaire (optionnel)</label>
                                    <textarea name="commentaire" class="modern-textarea" rows="3" placeholder="Ajoutez vos observations..."></textarea>
                                </div>

                                <!-- Footer -->
                                <div class="modal-footer-modern">
                                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                                        Annuler
                                    </button>
                                    <button type="submit" class="btn-submit" {{ $quantiteRecue >= $quantiteTotale ? 'disabled' : '' }}>
                                        <i class="fas fa-check"></i>
                                        {{ $quantiteRecue >= $quantiteTotale ? 'Réception Terminée' : 'Valider Réception' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="factures-grid">
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <div class="empty-title">Aucune facture trouvée</div>
                <div class="empty-text">Il n'y a actuellement aucune facture confirmée à suivre.</div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
// Ensure Bootstrap JS is loaded
if (typeof bootstrap === 'undefined') {
    console.error('Bootstrap JS is not loaded! Ensure <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"> is included in layouts.service_achat.');
} else {
    console.log('Bootstrap JS loaded');
}

// Handle modal close focus for accessibility
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.modal').forEach(function(modal) {
        modal.addEventListener('hidden.bs.modal', function() {
            console.log('Modal hidden, shifting focus');
            const firstButton = document.querySelector('.reception-btn-primary');
            if (firstButton) {
                firstButton.focus();
            }
        });
    });
});
</script>