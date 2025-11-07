@extends('layouts.service_achat')

@section('title', 'Bande de Commande - Service Achat')

@section('styles')
<style>
    body{
    }
    .consultation-page {
        min-height: 100vh;
        background: linear-gradient(135deg, #ff3e3e 0%, #ff0000 100%);
        padding: 100px 0 2rem;
        position: relative;
        overflow: hidden;
        width: 100%;
    }

    .consultation-page::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
        pointer-events: none;
        z-index: 1;
    }

    .page-header {
        text-align: center;
        padding: 3rem 2rem 2rem;
        position: relative;
        z-index: 2;
    }

    .page-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
        line-height: 1.2;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .page-subtitle {
        font-family: 'Inter', sans-serif;
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.1rem;
        font-weight: 400;
        letter-spacing: -0.01em;
    }

    /* Filter Section */
    .filter-section {
        padding: 2rem;
        position: relative;
        z-index: 2;
        margin-bottom: 1rem;
    }

    .filter-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow:
            0 8px 32px rgba(0, 0, 0, 0.1),
            0 4px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.3);
        animation: slideInUp 0.6s ease-out 0.1s both;
    }

    .filter-form {
        display: flex;
        gap: 1rem;
        align-items: end;
        flex-wrap: wrap;
    }

    .filter-group {
        flex: 1;
        min-width: 200px;
    }

    .filter-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        display: block;
    }

    .filter-select,
    .filter-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        background: white;
        transition: all 0.3s ease;
    }

    .filter-select:focus,
    .filter-input:focus {
        outline: none;
        border-color: #ff0000;
        box-shadow: 0 0 0 4px rgba(255, 157, 0, 0.1);
        transform: translateY(-1px);
    }

    .filter-btn {
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #ff0000, #ff0000);
        color: white;
        border: none;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 12px rgba(255, 157, 0, 0.3);
    }

    .filter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(255, 157, 0, 0.4);
    }

    .reset-btn {
        padding: 0.75rem 1.5rem;
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        border: 2px solid rgba(108, 117, 125, 0.2);
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .reset-btn:hover {
        background: rgba(108, 117, 125, 0.2);
        transform: translateY(-1px);
        color: #6c757d;
        text-decoration: none;
    }

    /* Full Width Grid Layout */
    .demandes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 2rem;
        padding: 0 2rem;
        animation: slideInUp 0.6s ease-out 0.3s both;
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: none;
    }

    .demande-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 2rem;
        box-shadow:
            0 8px 32px rgba(0, 0, 0, 0.1),
            0 4px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        animation: slideInUp 0.6s ease-out forwards;
        opacity: 0;
    }

    .demande-card:nth-child(1) { animation-delay: 0.1s; }
    .demande-card:nth-child(2) { animation-delay: 0.2s; }
    .demande-card:nth-child(3) { animation-delay: 0.3s; }
    .demande-card:nth-child(4) { animation-delay: 0.4s; }
    .demande-card:nth-child(5) { animation-delay: 0.5s; }
    .demande-card:nth-child(6) { animation-delay: 0.6s; }

    .demande-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #ff0000, #ff0000);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
    }

    .demande-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow:
            0 20px 40px rgba(0, 0, 0, 0.15),
            0 10px 20px rgba(0, 0, 0, 0.1);
    }

    .demande-card:hover::before {
        transform: scaleX(1);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.5rem;
    }

    .demande-id {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1.1rem;
        color: #ff0000;
        background: rgba(255, 157, 0, 0.1);
        padding: 0.5rem 1rem;
        border-radius: 12px;
        border: 1px solid rgba(255, 157, 0, 0.2);
    }

    .demande-date {
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        color: #6c757d;
        display: flex;
        align-items: center;
    }

    .demande-date i {
        margin-right: 0.5rem;
        color: #ff0000;
    }

    .card-body {
        margin-bottom: 1.5rem;
    }

    .demande-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 1.2rem;
        color: #2c3e50;
        margin-bottom: 1rem;
        line-height: 1.4;
    }

    .demande-requester {
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        color: #6c757d;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
    }

    .demande-requester i {
        margin-right: 0.5rem;
        color: #ff0000;
    }

    .demande-department {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        background: rgba(255, 157, 0, 0.1);
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        border: 1px solid rgba(255, 157, 0, 0.2);
    }

    .demande-department i {
        margin-right: 0.5rem;
        color: #ff0000;
        font-size: 0.8rem;
    }

    .card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .status-badge {
        padding: 0.6rem 1.2rem;
        border-radius: 25px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
    }

    .status-badge i {
        margin-right: 0.5rem;
        font-size: 0.9rem;
    }

    .status-pending {
        background: linear-gradient(135deg, rgba(255, 193, 7, 0.15), rgba(255, 157, 0, 0.15));
        color: #ff0000;
        border: 1px solid rgba(255, 193, 7, 0.3);
    }

    .status-approved {
        background: linear-gradient(135deg, rgba(40, 167, 69, 0.15), rgba(34, 197, 94, 0.15));
        color: #28a745;
        border: 1px solid rgba(40, 167, 69, 0.3);
    }

    .status-rejected {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.15), rgba(239, 68, 68, 0.15));
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.3);
    }

    .action-btn {
        padding: 0.8rem 1.8rem;
        border-radius: 15px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        background: linear-gradient(135deg, #ff0000, #ff0000);
        color: white;
        box-shadow: 0 4px 16px rgba(255, 157, 0, 0.3);
        position: relative;
        overflow: hidden;
    }

    .action-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(255, 157, 0, 0.4);
        color: white;
    }

    .action-btn:hover::before {
        left: 100%;
    }

    .action-btn i {
        margin-right: 0.5rem;
    }

    .empty-state {
        text-align: center;
        padding: 6rem 2rem;
        color: #6c757d;
        animation: slideInUp 0.6s ease-out 0.3s both;
        grid-column: 1 / -1;
    }

    .empty-icon {
        font-size: 5rem;
        color: #ffffff;
        margin-bottom: 2rem;
        opacity: 0.6;
        animation: float 3s ease-in-out infinite;
    }

    .empty-title {
        font-family: 'Poppins', sans-serif;
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #2c3e50;
    }

    .empty-text {
        font-family: 'Inter', sans-serif;
        font-size: 1.1rem;
        color: #6c757d;
    }

    /* Pagination Styles */
    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 30px;
        margin-bottom: 30px;
        grid-column: 1 / -1;
    }
    
    .pagination {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        background: white;
        border-radius: 10px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    
    .pagination li {
        margin: 0;
    }
    
    .pagination li a,
    .pagination li span {
        display: block;
        padding: 12px 18px;
        text-decoration: none;
        color: #2c3e50;
        font-weight: 500;
        transition: all 0.3s ease;
        border-right: 1px solid #eee;
    }
    
    .pagination li:last-child a,
    .pagination li:last-child span {
        border-right: none;
    }
    
    .pagination li a:hover {
        background: linear-gradient(135deg, #ff0000, #ff0000);
        color: white;
    }
    
    .pagination li.active span {
        background: linear-gradient(135deg, #ff0000, #ff0000);
        color: white;
    }
    
    .pagination li.disabled span {
        color: #ccc;
        cursor: not-allowed;
    }

    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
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

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
    }

    @media (max-width: 768px) {
        .consultation-page {
            padding: 80px 0 2rem;
        }

        .page-title {
            font-size: 2rem;
        }

        .page-header {
            padding: 2rem 1rem;
        }

        .filter-section {
            padding: 1rem;
        }

        .filter-form {
            flex-direction: column;
            gap: 1rem;
        }

        .filter-group {
            min-width: auto;
        }

        .filter-btn,
        .reset-btn {
            justify-content: center;
            width: 100%;
        }

        .demandes-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
            padding: 0 1rem;
        }

        .demande-card {
            padding: 1.5rem;
        }

        .card-footer {
            flex-direction: column;
            gap: 1rem;
            align-items: stretch;
        }

        .action-btn {
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<div class="consultation-page">
    <div class="page-header">
        <h1 class="page-title">Bande de Commande</h1>
        <p class="page-subtitle">Liste des demandes confirmées par le directeur</p>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <div class="filter-card">
            <form method="GET" action="{{ route('service_achat_bande_commande') }}" class="filter-form">
                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-building me-1"></i>Département
                    </label>
                    <select name="departement" class="filter-select">
                        <option value="all" {{ request('departement') == 'all' || !request('departement') ? 'selected' : '' }}>
                            Tous les départements
                        </option>
                        @foreach($departements as $departement)
                            <option value="{{ $departement->id }}" {{ request('departement') == $departement->id ? 'selected' : '' }}>
                                {{ $departement->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label class="filter-label">
                        <i class="fas fa-search me-1"></i>Recherche
                    </label>
                    <input type="text" name="search" class="filter-input"
                           placeholder="Titre, description ou nom d'employé..."
                           value="{{ request('search') }}">
                </div>

                <div class="filter-group" style="flex: 0;">
                    <button type="submit" class="filter-btn">
                        <i class="fas fa-filter"></i>
                        Filtrer
                    </button>
                </div>

                @if(request()->hasAny(['departement', 'search']))
                <div class="filter-group" style="flex: 0;">
                    <a href="{{ route('service_achat_bande_commande') }}" class="reset-btn">
                        <i class="fas fa-times"></i>
                        Réinitialiser
                    </a>
                </div>
                @endif
            </form>
        </div>
    </div>

    @if(count($demandes) > 0)
        <div class="demandes-grid">
            @foreach($demandes as $demande)
            <div class="demande-card">
                <div class="card-header">
                    <div class="demande-id">#{{ $demande->id }}</div>
                    <div class="demande-date">
                        <i class="fas fa-calendar-alt"></i>
                        {{ \Carbon\Carbon::parse($demande->date_demande)->format('d/m/Y') }}
                    </div>
                </div>

                <div class="card-body">
                    <h3 class="demande-title">{{ $demande->titre }}</h3>
                    <div class="demande-requester">
                        <i class="fas fa-user"></i>
                        {{ $demande->Utilisateur->prenom ?? 'N/A' }} {{ $demande->Utilisateur->nom ?? '' }}
                    </div>
                    <div class="demande-department">
                        <i class="fas fa-building"></i>
                        {{ $demande->Utilisateur->Departement->name ?? 'Département non défini' }}
                    </div>
                    
                    @if($demande->DemandeServiceAchat)
                    <div class="demande-requester">
                        <i class="fas fa-box"></i>
                        {{ $demande->DemandeServiceAchat->nom_produit ?? 'N/A' }} ({{ $demande->DemandeServiceAchat->quantite ?? 'N/A' }} unités)
                    </div>
                    <div class="demande-requester">
                        <i class="fas fa-euro-sign"></i>
                        {{ number_format($demande->DemandeServiceAchat->montant ?? 0, 2, ',', ' ') }} DHS
                    </div>
                    <div class="demande-requester">
                        <i class="fas fa-truck"></i>
                        {{ $demande->DemandeServiceAchat->Fournisseur->nom ?? $demande->DemandeServiceAchat->nom_fournisseur ?? 'Fournisseur non défini' }}
                    </div>
                    @endif
                </div>

                <div class="card-footer">
                    <span class="status-badge status-approved">
                        <i class="fas fa-check-circle"></i>
                        Confirmée par directeur
                    </span>

                    <a href="{{ route('service_achat_export_bande_commande', $demande->id) }}" class="action-btn" target="_blank">
                        <i class="fas fa-file-export"></i>
                        Exporter Bande
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination Controls -->
        @if($demandes->hasPages())
            <div class="pagination-container">
                {{ $demandes->links('vendor.pagination.default') }}
            </div>
        @endif
    @else
        <div class="demandes-grid">
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <div class="empty-title">Aucune demande trouvée</div>
                <div class="empty-text">Il n'y a actuellement aucune demande confirmée par le directeur.</div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<style>
    /* Enhanced focus states */
    .form-control:focus,
    .form-select:focus {
        border-color: #ff0000 !important;
        box-shadow: 0 0 0 4px rgba(255, 157, 0, 0.15) !important;
        transform: translateY(-2px);
    }

    /* Button hover effects */
    .btn:hover {
        transform: translateY(-2px);
    }
</style>

<script>
    // Enhanced page load animations
    document.addEventListener('DOMContentLoaded', function() {
        // Animate cards
        const cards = document.querySelectorAll('.demande-card');
        cards.forEach((card, index) => {
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100 * (index + 1));
        });

        // Enhanced card hover effects
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px) scale(1.02)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    });
</script>
@endsection