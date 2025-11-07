@extends('layouts.master_directeur')

@section('title', 'Demandes Clôturées - ProcureFlow')

@section('styles')
<style>
    body{

    }
    .cloturees-container {
        min-height: 100vh;
        position: relative;
        overflow: hidden;
        padding-top: 100px;
background: #ff7070 !important;
background: linear-gradient(90deg, rgb(253, 154, 154) 0%, rgba(253, 29, 29, 1) 50%, rgb(255, 79, 79) 100%) !important; 
  
    }

    .cloturees-container::before {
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
        color: #ffffff;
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
         backdrop-filter: blur(22px) saturate(88%);
    -webkit-backdrop-filter: blur(22px) saturate(88%);
    background-color: rgba(255, 255, 255, 0.64);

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

    .filter-select,
    .filter-input {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        border: 1px solid #e1e5e9;
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        background: white;
        width: 200px;
    }

    .filter-select:focus,
    .filter-input:focus {
        outline: none;
        border-color: #27ae60;
        box-shadow: 0 0 0 3px rgba(39, 174, 96, 0.1);
    }

    .filter-btn {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        background: linear-gradient(135deg, #ff5900, #cc2e2e);
        color: white;
        border: none;
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
    }

    .filter-btn-reset {
        background: linear-gradient(135deg, #6c757d, #5a6268);
    }

    .filter-btn:hover,
    .filter-btn-reset:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .stats-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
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
        background: linear-gradient(90deg, #ae2727, #ff0000, #ae2727);
        background-size: 200% 100%;
        animation: shimmer 3s ease-in-out infinite;
        z-index: -1;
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

    .stat-icon-success {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
    }

    .stat-label {
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 0.25rem;
    }

    .stat-value {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        font-weight: 800;
        color: #2c3e50;
        margin-bottom: 0;
    }

    .table-card {
        backdrop-filter: blur(25px) saturate(50%);
    -webkit-backdrop-filter: blur(25px) saturate(50%);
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
        z-index: 1;
    }

    .table-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ae2727, #ff0000, #ae2727);
        background-size: 200% 100%;
        animation: shimmer 3s ease-in-out infinite;
        z-index: -1;
    }

    .table-header {
        padding: 1.5rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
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
        color: #2c3e50;
        background: rgba(39, 174, 96, 0.1);
        padding: 1rem 1.25rem;
        text-align: left;
        border-bottom: 2px solid #ae2727;
    }

    .modern-table td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        vertical-align: middle;
    }

    .modern-table tr:last-child td {
        border-bottom: none;
    }

    .modern-table tr:hover td {
        background: rgba(39, 174, 96, 0.03);
    }

    .demande-id {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        color: #ae2727;
        font-size: 1.1rem;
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
        border: 2px solid #27ae60;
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

    .download-btn {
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
        margin: 0.25rem;
    }

    .download-btn-primary {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
    }

    .download-btn-success {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
    }

    .download-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .download-btn:active {
        transform: translateY(0);
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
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
        background: linear-gradient(135deg, rgba(39, 174, 96, 0.1), rgba(46, 204, 113, 0.1));
        color: #ae2727;
        transform: translateY(-2px);
    }

    .pagination .active span {
        background: linear-gradient(135deg, #ff0000, #cc2e2e);
        color: white;
        box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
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
        .cloturees-container {
            padding-top: 80px;
        }

        .page-title {
            font-size: 2rem;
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

        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-select,
        .filter-input {
            width: 100%;
        }
    }

    @media (max-width: 576px) {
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
<div class="cloturees-container">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-check-circle me-3"></i>Demandes Clôturées
            </h1>
            <p class="page-subtitle">
                Liste complète des demandes d'achat qui ont été clôturées
            </p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        

        <div class="stats-card">
            <div class="row">
                <div class="col-md-12">
                    <div class="stat-item">
                        <div class="stat-icon stat-icon-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-label">Demandes Clôturées</div>
                        <div class="stat-value">{{ $demandesCloturees->total() }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Controls -->
        <div class="filter-section">
            <form method="GET" action="{{ route('directeur.suivi.cloturees') }}" class="filter-form">
                <select name="departement" class="filter-select">
                    <option value="">Tous les départements</option>
                    @foreach($departements as $departement)
                        <option value="{{ $departement->id }}" {{ request('departement') == $departement->id ? 'selected' : '' }}>
                            {{ $departement->name }}
                        </option>
                    @endforeach
                </select>
                <input type="date" name="date_debut" class="filter-input" value="{{ request('date_debut') }}" placeholder="Date de début">
                <input type="date" name="date_fin" class="filter-input" value="{{ request('date_fin') }}" placeholder="Date de fin">
                <button type="submit" class="filter-btn">
                    <i class="fas fa-filter me-1"></i> Appliquer
                </button>
                <a href="{{ route('directeur.suivi.cloturees') }}" class="filter-btn filter-btn-reset">
                    <i class="fas fa-undo me-1"></i> Réinitialiser
                </a>
            </form>
        </div>

        @if($demandesCloturees->count() > 0)
            <div class="table-card">
                <div class="table-header">
                    <h2 class="table-title">
                        <i class="fas fa-list"></i>
                        Liste des Demandes Clôturées
                    </h2>
                    <p class="table-subtitle">
                        {{ $demandesCloturees->total() }} demande(s) clôturée(s)
                    </p>
                </div>
                <div class="table-responsive">
                    <table class="modern-table">
                        <thead style="background:white;">
                            <tr>
                                <th><i class="fas fa-hashtag me-1"></i> Demande</th>
                                <th><i class="fas fa-user me-1"></i> Demandeur</th>
                                <th><i class="fas fa-building me-1"></i> Département</th>
                                <th><i class="fas fa-box me-1"></i> Produit</th>
                                <th class="text-end"><i class="fas fa-dollar-sign me-1"></i> Montant</th>
                                <th><i class="fas fa-calendar-check me-1"></i> Date Clôture</th>
                                <th class="text-center"><i class="fas fa-download me-1"></i> Téléchargements</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($demandesCloturees as $demande)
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
                                    <div class="product-name">{{ $demande->DemandeServiceAchat->nom_produit ?? 'N/A' }}</div>
                                </td>
                                <td class="text-end">
                                    <div class="amount">{{ number_format($demande->DemandeServiceAchat->montant ?? 0, 2, ',', ' ') }} DHS</div>
                                </td>
                                <td>
                                    <span>{{ $demande->Cloture ? $demande->Cloture->date_cloture->format('d/m/Y') : 'N/A' }}</span>
                                </td>
                                <td class="text-center">
                                    @if($demande->Cloture)
                                        <div class="btn-group-vertical" role="group">
                                            <a href="{{ route('directeur.download.zip.cloture', $demande->Cloture->id) }}"
                                               class="download-btn download-btn-primary">
                                                <i class="fas fa-download me-1"></i> ZIP Complet
                                            </a>
                                            @if($demande->Cloture->rapport_pdf_path)
                                                <a href="{{ route('directeur.download.rapport.cloture', $demande->Cloture->id) }}"
                                                   class="download-btn download-btn-success mt-1">
                                                    <i class="fas fa-file-pdf me-1"></i> Rapport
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
            </div>

            <!-- Pagination -->
            <div class="pagination-container">
                {{ $demandesCloturees->links('pagination::bootstrap-4') }}
            </div>
        @else
            <div class="table-card">
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="empty-title">Aucune demande clôturée</h3>
                    <p class="empty-message">
                        Les demandes clôturées apparaîtront ici une fois qu'elles auront été traitées par le service comptable.
                    </p>
                </div>
            </div>
        @endif
    </div>
</div>

@section('scripts')
<script>
    // Ensure Bootstrap JS is loaded
    if (typeof bootstrap === 'undefined') {
        console.error('Bootstrap JS is not loaded! Ensure <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"> is included in layouts.master_directeur.');
    } else {
        console.log('Bootstrap JS loaded');
    }

    // Handle form submission to maintain filters
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        if (filterForm) {
            filterForm.addEventListener('submit', function(e) {
                // Remove empty inputs to clean up URL
                const inputs = filterForm.querySelectorAll('input, select');
                inputs.forEach(input => {
                    if (!input.value) {
                        input.removeAttribute('name');
                    }
                });
            });
        }
    });
</script>
@endsection