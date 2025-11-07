
@extends('layouts.service_achat')

@section('title', 'État des Demandes - Service Achat')

@section('styles')
<style>
    body {
    }
    .etat-page {
        min-height: 100vh;
        background: linear-gradient(135deg, #ff3e3e 0%, #ff0000 100%);
        padding: 100px 0 2rem;
        position: relative;
        overflow: hidden;
        width: 100%;
    }

    .etat-page::before {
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

    /* Stats Section */
    .stats-section {
        padding: 0 2rem 2rem;
        position: relative;
        z-index: 2;
        width: 100%;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .stats-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow:
            0 8px 32px rgba(0, 0, 0, 0.1),
            0 4px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.3);
        text-align: center;
        animation: slideInUp 0.6s ease-out forwards;
        opacity: 0;
        transition: all 0.3s ease;
    }

    .stats-card:nth-child(1) { animation-delay: 0.1s; }
    .stats-card:nth-child(2) { animation-delay: 0.2s; }
    .stats-card:nth-child(3) { animation-delay: 0.3s; }
    .stats-card:nth-child(4) { animation-delay: 0.4s; }
    .stats-card:nth-child(5) { animation-delay: 0.5s; }
    .stats-card:nth-child(6) { animation-delay: 0.6s; }

    /* Filter Cards */
    .filter-card {
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .filter-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #ff0000, #cc0000);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.3s ease;
    }

    .filter-card:hover {
        transform: translateY(-4px) scale(1.05);
        box-shadow:
            0 12px 24px rgba(0, 0, 0, 0.15),
            0 6px 12px rgba(0, 0, 0, 0.1);
    }

    .filter-card:hover::before {
        transform: scaleX(1);
    }

    .filter-card.active {
        background: linear-gradient(135deg, #500d0d, #cc0000);
        border-color: #ff0000;
        transform: translateY(-2px);
        box-shadow:
            0 12px 24px rgba(255, 0, 0, 0.4),
            0 6px 12px rgba(255, 0, 0, 0.2);
    }

    .filter-card.active .stats-number,
    .filter-card.active .stats-label {
        color: white !important;
    }

    .filter-card.active::before {
        transform: scaleX(1);
    }

    .stats-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 0, 0, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.75rem;
        color: #ff0000;
        font-size: 1.1rem;
        transition: all 0.3s ease;
    }

    .filter-card:hover .stats-icon {
        background: #ff0000;
        color: white;
        transform: scale(1.1);
    }

    .filter-card.active .stats-icon {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        transform: scale(1.1);
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .stats-number {
        font-family: 'Poppins', sans-serif;
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 0.25rem;
    }

    .stats-label {
        font-family: 'Inter', sans-serif;
        font-size: 0.8rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Status Colors */
    .stats-all { color: #2c3e50; }
    .stats-accepte-respo { color: #6c757d; }
    .stats-lance-achat { color: #28a745; }
    .stats-accepte-directeur { color: #17a2b8; }
    .stats-receptionne { color: #20c997; }
    .stats-cloture { color: #6f42c1; }
    .stats-au-cours-de-reception { color: #ffc107; }

    /* Demandes Hidden/Visible */
    .demande-card.hidden {
        display: none;
    }

    .demande-card.visible {
        display: block;
        animation: slideInUp 0.4s ease-out forwards;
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

    /* Modern Cards Grid */
    .demandes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        gap: 1.5rem;
        padding: 0 2rem;
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: none;
    }

    .demande-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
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
        background: linear-gradient(90deg, #ff0000, #cc0000);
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

    .card-header-modern {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.5rem;
    }

    .demande-info {
        flex: 1;
    }

    .demande-id {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        color: #6c757d;
        background: rgba(255, 0, 0, 0.1);
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        display: inline-block;
        border: 1px solid rgba(255, 0, 0, 0.2);
        margin-bottom: 0.5rem;
    }

    .demande-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1.2rem;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .demande-description {
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        color: #6c757d;
        line-height: 1.5;
        margin-bottom: 1rem;
    }

    .status-badge {
        padding: 0.75rem 1rem;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.85rem;
        text-align: center;
        min-width: 120px;
        border: 2px solid;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Status Badge Colors */
    .status-en-attente {
        background: rgba(0, 123, 255, 0.1);
        color: #007bff;
        border-color: rgba(0, 123, 255, 0.3);
    }

    .status-accepte-respo {
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        border-color: rgba(108, 117, 125, 0.3);
    }

    .status-lance-achat {
        background: rgba(40, 167, 69, 0.1);
        color: #28a745;
        border-color: rgba(40, 167, 69, 0.3);
    }

    .status-a-modifier {
        background: rgba(255, 193, 7, 0.1);
        color: #ffc107;
        border-color: rgba(255, 193, 7, 0.3);
    }

    .status-refuse {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        border-color: rgba(220, 53, 69, 0.3);
    }

    .status-accepte-directeur {
        background: rgba(23, 162, 184, 0.1);
        color: #17a2b8;
        border-color: rgba(23, 162, 184, 0.3);
    }

    .status-receptionne {
        background: rgba(32, 201, 151, 0.1);
        color: #20c997;
        border-color: rgba(32, 201, 151, 0.3);
    }

    .status-cloture {
        background: rgba(111, 66, 193, 0.1);
        color: #6f42c1;
        border-color: rgba(111, 66, 193, 0.3);
    }

    .card-body-modern {
        margin-bottom: 1.5rem;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
        padding: 0.5rem;
        background: rgba(0, 0, 0, 0.02);
        border-radius: 8px;
    }

    .info-label {
        font-family: 'Inter', sans-serif;
        font-size: 0.8rem;
        color: #6c757d;
        font-weight: 500;
        display: flex;
        align-items: center;
    }

    .info-label i {
        margin-right: 0.5rem;
        color: #ff0000;
        width: 14px;
    }

    .info-value {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        color: #2c3e50;
        font-weight: 600;
    }

    .download-section {
        background: rgba(0, 0, 0, 0.02);
        border-radius: 12px;
        padding: 1rem;
        text-align: center;
    }

    .download-btn {
        background: linear-gradient(135deg, #ff0000, #cc0000);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(255, 0, 0, 0.3);
    }

    .download-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(255, 0, 0, 0.4);
        color: white;
        text-decoration: none;
    }

    .no-download {
        color: #6c757d;
        font-style: italic;
        font-size: 0.9rem;
    }

    .empty-state {
        text-align: center;
        padding: 6rem 2rem;
        color: rgba(255, 255, 255, 0.8);
        grid-column: 1 / -1;
        animation: slideInUp 0.6s ease-out 0.3s both;
    }

    .empty-icon {
        font-size: 5rem;
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 2rem;
        animation: float 3s ease-in-out infinite;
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
        .etat-page {
            padding: 80px 0 2rem;
        }

        .page-title {
            font-size: 2rem;
        }

        .page-header,
        .stats-section {
            padding: 2rem 1rem;
        }

        .demandes-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
            padding: 0 1rem;
        }

        .demande-card {
            padding: 1.5rem;
        }

        .card-header-modern {
            flex-direction: column;
            gap: 1rem;
            align-items: stretch;
        }

        .status-badge {
            text-align: left;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }

        .stats-card {
            padding: 1rem;
        }

        .stats-number {
            font-size: 1.4rem;
        }
    }
</style>
@endsection

@section('content')
<div class="etat-page">
    <div class="page-header">
        <h1 class="page-title">État des Demandes</h1>
        <p class="page-subtitle">Suivi complet de toutes les demandes d'achat</p>
    </div>

    <!-- Filtres Section -->
    <div class="stats-section">
        <div class="stats-grid">
            @php
                // Seulement les statuts pertinents pour le service d'achat
                $statsConfig = [
                    'all' => ['label' => 'Toutes', 'class' => 'stats-all', 'icon' => 'fas fa-list'],
                    2 => ['label' => 'À Traiter', 'class' => 'stats-accepte-respo', 'icon' => 'fas fa-tasks'],
                    3 => ['label' => 'Lancé Par Service Achat', 'class' => 'stats-lance-achat', 'icon' => 'fas fa-shopping-cart'],
                    4 => ['label' => 'Accepté Dir.', 'class' => 'stats-accepte-directeur', 'icon' => 'fas fa-user-check'],
                    5 => ['label' => 'En Cours de Réception', 'class' => 'stats-au-cours-de-reception', 'icon' => 'fas fa-box-open'],
                    6 => ['label' => 'Réceptionné', 'class' => 'stats-receptionne', 'icon' => 'fas fa-check-circle'],
                    7 => ['label' => 'Clôturé', 'class' => 'stats-cloture', 'icon' => 'fas fa-archive']
                ];
            @endphp

            @foreach($statsConfig as $statut => $info)
                <div class="stats-card filter-card" data-filter="{{ $statut }}" onclick="filterDemandes('{{ $statut }}')">
                    <div class="stats-icon">
                        <i class="{{ $info['icon'] }}"></i>
                    </div>
                    <div class="stats-number {{ $info['class'] }}">{{ $stats[$statut] }}</div>
                    <div class="stats-label {{ $info['class'] }}">{{ $info['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Demandes Grid -->
    @if(count($demandes) > 0)
        <div class="demandes-grid" id="demandes-container">
            @foreach($demandes as $demande)
            <div class="demande-card" data-statut="{{ $demande->statut }}">
                <div class="card-header-modern">
                    <div class="demande-info">
                        <span class="demande-id">ID: #{{ $demande->id }}</span>
                        <h3 class="demande-title">{{ $demande->titre }}</h3>
                        <p class="demande-description">{{ Str::limit($demande->description_besoins, 100) }}</p>
                    </div>
                    <div class="status-badge
                        @if($demande->statut == 2) status-accepte-respo
                        @elseif($demande->statut == 3) status-lance-achat
                        @elseif($demande->statut == 4) status-accepte-directeur
                        @elseif($demande->statut == 5) status-au-cours-de-reception
                        @elseif($demande->statut == 6) status-receptionne
                        @elseif($demande->statut == 7) status-cloture
                        @endif">
                        @if($demande->statut == 2) À Traiter
                        @elseif($demande->statut == 3) Lancé Par Service Achat
                        @elseif($demande->statut == 4) Accepté Dir.
                        @elseif($demande->statut == 5) En Cours de Réception
                        @elseif($demande->statut == 6) Réceptionné
                        @elseif($demande->statut == 7) Clôturé
                        @endif
                    </div>
                </div>

                <div class="card-body-modern">
                    <div class="info-row">
                        <span class="info-label">
                            <i class="fas fa-user"></i>
                            Employé
                        </span>
                        <span class="info-value">{{ $demande->Utilisateur->nom ?? 'N/A' }} {{ $demande->Utilisateur->prenom ?? '' }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">
                            <i class="fas fa-building"></i>
                            Département
                        </span>
                        <span class="info-value">{{ $demande->Utilisateur->Departement->name ?? 'N/A' }}</span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">
                            <i class="fas fa-calendar"></i>
                            Date
                        </span>
                        <span class="info-value">{{ \Carbon\Carbon::parse($demande->date_demande)->format('d/m/Y') }}</span>
                    </div>
                </div>

                <!-- Download Section -->
                <div class="download-section">
                    @if($demande->statut == 6 && $demande->Cloture)
                        <a href="{{ route('service_achat.download.zip.cloture', $demande->Cloture->id) }}" class="download-btn">
                            <i class="fas fa-download"></i>
                            Télécharger ZIP Complet
                        </a>
                    @else
                        <span class="no-download">Téléchargement non disponible</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        <!-- Ajout de la pagination -->
        <div class="pagination-container">
            {{ $demandes->onEachSide(1)->links('pagination::bootstrap-4') }}
        </div>
    @else
        <div class="demandes-grid">
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-list-alt"></i>
                </div>
                <div class="empty-title">Aucune demande trouvée</div>
                <div class="empty-text">Il n'y a actuellement aucune demande d'achat à afficher.</div>
            </div>
        </div>
    @endif
</div>

<script>
// Fonction de filtrage des demandes
function filterDemandes(statut) {
    console.log('Filtrage par statut:', statut);

    // Mettre à jour les cards de filtre
    const filterCards = document.querySelectorAll('.filter-card');
    filterCards.forEach(card => {
        card.classList.remove('active');
        if (card.dataset.filter === statut) {
            card.classList.add('active');
        }
    });

    // Filtrer les demandes
    const demandeCards = document.querySelectorAll('.demande-card');
    let visibleCount = 0;

    demandeCards.forEach((card, index) => {
        const cardStatut = card.dataset.statut;

        if (statut === 'all' || cardStatut === statut) {
            card.classList.remove('hidden');
            card.classList.add('visible');
            // Animation échelonnée
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 50);
            visibleCount++;
        } else {
            card.classList.add('hidden');
            card.classList.remove('visible');
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
        }
    });

    // Afficher/masquer le message vide
    const emptyState = document.querySelector('.empty-state');
    if (emptyState) {
        if (visibleCount === 0) {
            emptyState.style.display = 'block';
        } else {
            emptyState.style.display = 'none';
        }
    }

    console.log(`${visibleCount} demandes affichées`);
}

// Initialiser le filtre au chargement de la page
document.addEventListener('DOMContentLoaded', function() {
    // Activer le filtre "Toutes" par défaut
    const allFilter = document.querySelector('[data-filter="all"]');
    if (allFilter) {
        allFilter.classList.add('active');
    }

    // Ajouter les styles de transition aux cards
    const demandeCards = document.querySelectorAll('.demande-card');
    demandeCards.forEach(card => {
        card.style.transition = 'all 0.3s ease';
        card.classList.add('visible');
    });
});
</script>
@endsection