@extends('layouts.master_comptable')

@section('styles')
<style>
    body {
        
    position: relative;
    min-height: 100vh;
    overflow-x: hidden; /* Empêche le débordement pendant le zoom */
}

body::before {
    
    content: '';
    position: fixed; /* Fixe le background */
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: url("{{ asset('images/background1.png') }}");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    z-index: -1; /* Place derrière tout le contenu */
    animation: backgroundZoom 30s ease-in-out infinite both;
}
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3f37c9;
        --success-color: #4cc9f0;
        --warning-color: #f72585;
        --light-bg: #f8f9fa;
        --dark-text: #212529;
        --light-text: #f8f9fa;
        --card-shadow: 0 10px 20px rgba(0,0,0,0.1);
        --transition: all 0.3s ease;
    }

    .filter-section {
        margin-top:80px;
 backdrop-filter: blur(25px) saturate(200%);
    -webkit-backdrop-filter: blur(25px) saturate(200%);
    background-color: rgba(107, 0, 0, 0.573);        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: var(--card-shadow);
        animation: fadeInDown 0.5s ease;
    }

    .filter-title {
        color: var(--light-text);
        font-weight: 600;
        margin-bottom: 20px;
        text-align: center;
    }

    .filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: end;
    }

    .filter-group {
        flex: 1;
        min-width: 200px;
    }

    .filter-label {
        display: block;
        color: var(--light-text);
        margin-bottom: 8px;
        font-weight: 500;
    }

    .filter-input, .filter-select {
        width: 100%;
        padding: 12px 15px;
        border: none;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.9);
        font-size: 16px;
        transition: var(--transition);
    }

    .filter-input:focus, .filter-select:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(255, 141, 141, 0.3);
        background: white;
    }

    .filter-btn {
      background-color: red; /* Fallback for old browsers */
background-image: linear-gradient(to bottom, red, rgb(211, 42, 42));;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 25px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-btn:hover {
        background: #d81b60;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(247, 37, 133, 0.3);
    }

    .demandes-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 25px;
        margin-top: 20px;
    }

    .demande-card {
        backdrop-filter: blur(25px) saturate(200%);
    -webkit-backdrop-filter: blur(25px) saturate(200%);
    background-color: rgba(255, 255, 255, 0.864);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: var(--card-shadow);
        transition: var(--transition);
        animation: fadeInUp 0.5s ease;
        animation-fill-mode: both;
    }

    .demande-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    .card-header {
backdrop-filter: blur(7px) saturate(180%);
    -webkit-backdrop-filter: blur(7px) saturate(180%);
background-image: linear-gradient(to bottom, rgb(183, 3, 3), rgb(157, 0, 0));         
        padding: 20px;
        position: relative;
    }

    .card-title {
        font-size: 18px;
        font-weight: 600;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color:white !important;
    }

    .card-body {
        padding: 20px;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }

    .info-label {
        font-weight: 500;
        color: #6c757d;
    }

    .info-value {
        font-weight: 500;
        color: var(--dark-text);
    }

    .progress-container {
        margin: 20px 0;
    }
    

    .progress-label {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        
    }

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

    .progress-bar {
        height: 12px;
        background: #ffb9b9;
        border-radius: 6px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(135deg, #a30808, #f90000);
        border-radius: 6px;
        transition: width 1s ease-in-out;
        position: relative;
    }

    .progress-fill::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        animation: shimmer 2s infinite;
    }

    .cloture-btn {
        background: linear-gradient(135deg, #a30808, #f90000);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 20px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }

    .cloture-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 176, 155, 0.3);
    }

    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-partial {
        background: #fff3cd;
        color: #856404;
    }

    .status-complete {
        background: #d4edda;
        color: #155724;
    }

    .no-demandes {
        grid-column: 1 / -1;
        text-align: center;
        padding: 50px;
        background: white;
        border-radius: 15px;
        box-shadow: var(--card-shadow);
    }

    .no-demandes i {
        font-size: 48px;
        color: #6c757d;
        margin-bottom: 20px;
    }

    .no-demandes p {
        font-size: 18px;
        color: #6c757d;
        margin: 0;
    }

    /* Animations */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes shimmer {
        0% {
            transform: translateX(-100%);
        }
        100% {
            transform: translateX(100%);
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .filter-form {
            flex-direction: column;
        }
        
        .filter-group {
            width: 100%;
        }
        
        .demandes-container {
            grid-template-columns: 1fr;
        }
    }

    /* Modal styles */
    .modal-content {
        border-radius: 15px;
        border: none;
    }

    .modal-header {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    .form-label {
        font-weight: 500;
        color: var(--dark-text);
    }

    .form-control, .form-select {
        border-radius: 8px;
        padding: 12px 15px;
        border: 1px solid #ced4da;
    }

    .btn-add-pdf {
        background: var(--primary-color);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 15px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: var(--transition);
    }

    .btn-add-pdf:hover {
        background: var(--secondary-color);
    }

    .btn-close-modal {
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 500;
        transition: var(--transition);
    }

    .btn-close-modal:hover {
        background: #5a6268;
    }

    .btn-confirm-cloture {
        background: linear-gradient(135deg, #b00000, #c93d3d);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 500;
        transition: var(--transition);
    }

    .btn-confirm-cloture:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(176, 0, 0, 0.3);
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
</style>
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="filter-section">
        <h2 class="filter-title">Filtrer les demandes</h2>
        <form method="GET" action="{{ route('comptable.consultation') }}" class="filter-form">
            <div class="filter-group">
                <label for="departement" class="filter-label">Département</label>
                <select name="departement" id="departement" class="filter-select">
                    <option value="all">Tous les départements</option>
                    @if(isset($departements))
                        @foreach($departements as $dept)
                            <option value="{{ $dept->id }}" {{ request('departement') == $dept->id ? 'selected' : '' }}>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            
            <div class="filter-group">
                <label for="search" class="filter-label">Rechercher par nom</label>
                <input type="text" name="search" id="search" class="filter-input" 
                       placeholder="Nom de l'employé..." value="{{ request('search') }}">
            </div>
            
            <div class="filter-group">
                <label for="sort" class="filter-label">Trier par</label>
                <select name="sort" id="sort" class="filter-select">
                    <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Plus récent</option>
                    <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Plus ancien</option>
                </select>
            </div>
            
            <div class="filter-group">
                <button type="submit" class="filter-btn">
                    <i class="fas fa-filter"></i> Filtrer
                </button>
            </div>
        </form>
    </div>

    <div class="demandes-container">
        @if($demandes->isEmpty())
            <div class="no-demandes">
                <i class="fas fa-inbox"></i>
                <p>Aucune demande trouvée</p>
            </div>
        @else
            @foreach($demandes as $demande)
                <div class="demande-card">
                    <div class="card-header">
                        <h3 class="card-title">{{ $demande->titre }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="info-row">
                            <span class="info-label">Département:</span>
                            <span class="info-value">{{ $demande->Utilisateur->Departement->name ?? 'N/A' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Employé:</span>
                            <span class="info-value">{{ $demande->Utilisateur->nom ?? 'N/A' }} {{ $demande->Utilisateur->prenom ?? '' }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Service Achat:</span>
                            <span class="info-value">{{ $demande->DemandeServiceAchat->Utilisateur->nom ?? 'N/A' }} {{ $demande->DemandeServiceAchat->Utilisateur->prenom ?? '' }}</span>
                        </div>
                        
                        <div class="progress-container">
                            <div class="progress-label">
                                <span>État de réception</span>
                                @if($demande->Reception && $demande->Reception->recetion_finale == 0)
                                    <span class="status-badge status-partial">
                                        {{ intval($demande->Reception->quantite_recue * 100 / $demande->DemandeServiceAchat->quantite) }}% Reçu
                                    </span>
                                @elseif($demande->Reception && $demande->Reception->recetion_finale == 1)
                                    <span class="status-badge status-complete">100% Reçu</span>
                                @else
                                    <span class="status-badge status-partial">0% Reçu</span>
                                @endif
                            </div>
                            <div class="progress-bar">
                                @if($demande->Reception && $demande->Reception->recetion_finale == 0)
                                    <div class="progress-fill" style="width: {{ intval($demande->Reception->quantite_recue * 100 / $demande->DemandeServiceAchat->quantite) }}%"></div>
                                @elseif($demande->Reception && $demande->Reception->recetion_finale == 1)
                                    <div class="progress-fill" style="width: 100%"></div>
                                @else
                                    <div class="progress-fill" style="width: 0%"></div>
                                @endif
                            </div>
                        </div>
                        
                        @if($demande->Reception && $demande->Reception->recetion_finale == 1)
                            <button type="button" class="cloture-btn" data-bs-toggle="modal" data-bs-target="#clotureModal{{ $demande->DemandeServiceAchat->id }}">
                                <i class="fas fa-check-circle"></i> Clôture
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif
    </div>
    
    <!-- Modals Section -->
    @foreach($demandes as $demande)
        @if($demande->Reception && $demande->Reception->recetion_finale == 1)
            <div class="modal fade" id="clotureModal{{ $demande->DemandeServiceAchat->id }}" tabindex="-1" aria-labelledby="clotureModalLabel{{ $demande->DemandeServiceAchat->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" id="clotureModalLabel{{ $demande->DemandeServiceAchat->id }}">
                                <i class="fas fa-check-circle"></i> Clôture de la demande
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('comptable.cloture') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <h6 class="text-primary">Informations de la demande</h6>
                                    <p><strong>Titre:</strong> {{ $demande->titre }}</p>
                                    <p><strong>Produit:</strong> {{ $demande->DemandeServiceAchat->nom_produit ?? 'N/A' }}</p>
                                    <p><strong>Quantité:</strong> {{ $demande->DemandeServiceAchat->quantite ?? 0 }}</p>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="commentaire_cloture_{{ $demande->DemandeServiceAchat->id }}" class="form-label">Commentaire de clôture</label>
                                    <textarea name="commentaire" id="commentaire_cloture_{{ $demande->DemandeServiceAchat->id }}" class="form-control" rows="3" placeholder="Ajoutez un commentaire pour la clôture..."></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Joindre des documents de clôture (PDF)</label>
                                    <div id="cloture-pdfs-container-{{ $demande->DemandeServiceAchat->id }}">
                                        <input type="file" name="cloture_pdfs[]" class="form-control mb-2" accept="application/pdf">
                                    </div>
                                    <button type="button" class="btn-add-pdf" onclick="addCloturePdfInput({{ $demande->DemandeServiceAchat->id }})">
                                        <i class="fas fa-plus"></i> Ajouter un autre PDF
                                    </button>
                                </div>
                                
                                <input type="hidden" name="id" value="{{ $demande->DemandeServiceAchat->id }}">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn-close-modal" data-bs-dismiss="modal">
                                    <i class="fas fa-times"></i> Annuler
                                </button>
                                <button type="submit" class="btn-confirm-cloture">
                                    <i class="fas fa-check"></i> Confirmer la clôture
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
    
    <!-- Pagination Controls -->
    @if($demandes->hasPages())
        <div class="pagination-container">
            {{ $demandes->links('vendor.pagination.default') }}
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function addCloturePdfInput(id) {
    var container = document.getElementById('cloture-pdfs-container-' + id);
    var input = document.createElement('input');
    input.type = 'file';
    input.name = 'cloture_pdfs[]';
    input.accept = 'application/pdf';
    input.className = 'form-control mb-2';
    container.appendChild(input);
}

// Add animation delay to cards for staggered effect
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.demande-card');
    cards.forEach((card, index) => {
        card.style.animationDelay = (index * 0.1) + 's';
    });

    // Handle modal close focus for accessibility
    document.querySelectorAll('.modal').forEach(function(modal) {
        modal.addEventListener('hidden.bs.modal', function() {
            console.log('Modal hidden, shifting focus');
            const firstButton = document.querySelector('.cloture-btn');
            if (firstButton) {
                firstButton.focus();
            }
        });
    });
});
</script>
@endsection