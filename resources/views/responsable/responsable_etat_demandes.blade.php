
@extends('layouts.master_responsable')

@section('title', 'État des Demandes - ProcureFlowr')

@section('styles')
<style>
    .status-container {
        min-height: 100vh;
        overflow: hidden;
        padding-top: 140px;

    }

    .status-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    
        z-index: 1;
    }

    .page-header {
        margin-top:100px;
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
        z-index: 2;
        animation: fadeInDown 0.8s ease-out;
    }

    .page-title {
        font-family: 'Playfair Display', serif;
        font-size: 3.5rem;
        font-weight: 800;
        color: rgb(255, 0, 0);
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
        text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        line-height: 1.2;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .page-subtitle {
        font-family: 'Inter', sans-serif;
        color: rgba(255, 0, 0, 0.9);
        font-size: 1.2rem;
        font-weight: 400;
        letter-spacing: -0.01em;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        min-height: 1.5rem;
    }

    /* Stats Cards */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
        position: relative;
        z-index: 2;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 2rem;
        box-shadow:
            0 20px 40px rgba(0, 0, 0, 0.1),
            0 8px 16px rgba(0, 0, 0, 0.05),
            inset 0 1px 0 rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        opacity: 1;
        transform: translateY(0);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        border-radius: 20px 20px 0 0;
        transition: all 0.3s ease;
    }

    .stat-card.pending::before { background: linear-gradient(90deg, #f39c12, #e67e22); }
    .stat-card.approved_by_responsable::before { background: linear-gradient(90deg, #27ae60, #2ecc71); }
    .stat-card.launched::before { background: linear-gradient(90deg, #9b59b6, #8e44ad); }
    .stat-card.approved_by_director::before { background: linear-gradient(90deg, #2ecc71, #27ae60); }
    .stat-card.received::before { background: linear-gradient(90deg, #1abc9c, #16a085); }
    .stat-card.total_reception::before { background: linear-gradient(90deg, #16a085, #1abc9c); }
    .stat-card.closed::before { background: linear-gradient(90deg, #34495e, #2c3e50); }
    .stat-card.to_modify::before { background: linear-gradient(90deg, #e67e22, #d35400); }
    .stat-card.rejected::before { background: linear-gradient(90deg, #e74c3c, #c0392b); }

    .stat-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow:
            0 30px 60px rgba(0, 0, 0, 0.15),
            0 12px 24px rgba(0, 0, 0, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.5rem;
        color: white;
        transition: all 0.3s ease;
    }

    .stat-card.pending .stat-icon { background: linear-gradient(135deg, #f39c12, #e67e22); }
    .stat-card.approved_by_responsable .stat-icon { background: linear-gradient(135deg, #27ae60, #2ecc71); }
    .stat-card.launched .stat-icon { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
    .stat-card.approved_by_director .stat-icon { background: linear-gradient(135deg, #2ecc71, #27ae60); }
    .stat-card.received .stat-icon { background: linear-gradient(135deg, #1abc9c, #16a085); }
    .stat-card.total_reception .stat-icon { background: linear-gradient(135deg, #16a085, #1abc9c); }
    .stat-card.closed .stat-icon { background: linear-gradient(135deg, #34495e, #2c3e50); }
    .stat-card.to_modify .stat-icon { background: linear-gradient(135deg, #e67e22, #d35400); }
    .stat-card.rejected .stat-icon { background: linear-gradient(135deg, #e74c3c, #c0392b); }

    .stat-card:hover .stat-icon {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .stat-number {
        font-family: 'Poppins', sans-serif;
        font-size: 2.5rem;
        font-weight: 800;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        line-height: 1;
    }

    .stat-label {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 0.95rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .stat-change {
        font-family: 'Inter', sans-serif;
        font-size: 0.8rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .stat-change.positive { color: #27ae60; }
    .stat-change.negative { color: #e74c3c; }
    .stat-change.neutral { color: #6c757d; }

    /* Filters */
    .filters-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow:
            0 20px 40px rgba(0, 0, 0, 0.1),
            0 8px 16px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.3);
        position: relative;
        z-index: 2;
        opacity: 1;
        transform: translateY(0);
    }

    .filters-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ff9d00, #ff6b35);
        border-radius: 20px 20px 0 0;
    }

    .filter-tabs {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .filter-tab {
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        border: 2px solid transparent;
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .filter-tab::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        transition: left 0.3s ease;
        border-radius: 25px;
    }

    .filter-tab.pending::before { background: linear-gradient(135deg, #f39c12, #e67e22); }
    .filter-tab.approved_by_responsable::before { background: linear-gradient(135deg, #27ae60, #2ecc71); }
    .filter-tab.launched::before { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
    .filter-tab.approved_by_director::before { background: linear-gradient(135deg, #2ecc71, #27ae60); }
    .filter-tab.received::before { background: linear-gradient(135deg, #1abc9c, #16a085); }
    .filter-tab.total_reception::before { background: linear-gradient(135deg, #16a085, #1abc9c); }
    .filter-tab.closed::before { background: linear-gradient(135deg, #34495e, #2c3e50); }
    .filter-tab.to_modify::before { background: linear-gradient(135deg, #e67e22, #d35400); }
    .filter-tab.rejected::before { background: linear-gradient(135deg, #e74c3c, #c0392b); }
    .filter-tab.all::before { background: linear-gradient(135deg, #ff9d00, #ff6b35); }

    .filter-tab:hover::before,
    .filter-tab.active::before {
        left: 0;
    }

    .filter-tab:hover,
    .filter-tab.active {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    .filter-tab span {
        position: relative;
        z-index: 1;
    }

    /* Requests Grid */
    .requests-grid {
        position: relative;
        z-index: 2;
    }

    .request-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        box-shadow:
            0 20px 40px rgba(0, 0, 0, 0.1),
            0 8px 16px rgba(0, 0, 0, 0.05),
            inset 0 1px 0 rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        opacity: 0;
        animation: fadeInCard 0.6s ease-out forwards;
    }

    .request-card:nth-child(1) { animation-delay: 0.1s; }
    .request-card:nth-child(2) { animation-delay: 0.2s; }
    .request-card:nth-child(3) { animation-delay: 0.3s; }
    .request-card:nth-child(4) { animation-delay: 0.4s; }
    .request-card:nth-child(5) { animation-delay: 0.5s; }
    .request-card:nth-child(n+6) { animation-delay: 0.6s; }

    .request-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        border-radius: 20px 20px 0 0;
        transition: all 0.3s ease;
    }

    .request-card.status--1::before { background: linear-gradient(90deg, #e74c3c, #c0392b); }
    .request-card.status-0::before { background: linear-gradient(90deg, #e67e22, #d35400); }
    .request-card.status-1::before { background: linear-gradient(90deg, #f39c12, #e67e22); }
    .request-card.status-2::before { background: linear-gradient(90deg, #27ae60, #2ecc71); }
    .request-card.status-3::before { background: linear-gradient(90deg, #9b59b6, #8e44ad); }
    .request-card.status-4::before { background: linear-gradient(90deg, #2ecc71, #27ae60); }
    .request-card.status-5::before { background: linear-gradient(90deg, #1abc9c, #16a085); }
    .request-card.status-6::before { background: linear-gradient(90deg, #16a085, #1abc9c); }
    .request-card.status-7::before { background: linear-gradient(90deg, #34495e, #2c3e50); }

    .request-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow:
            0 30px 60px rgba(0, 0, 0, 0.15),
            0 12px 24px rgba(0, 0, 0, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);
    }

    .request-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .request-id {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        color: #ff9d00;
        font-size: 0.9rem;
        background: rgba(255, 157, 0, 0.1);
        padding: 0.5rem 1rem;
        border-radius: 25px;
        border: 2px solid rgba(255, 157, 0, 0.2);
    }

    .request-date {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .request-title {
        font-family: 'Poppins', sans-serif;
        font-size: 1.4rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1rem;
        line-height: 1.3;
    }

    .request-description {
        font-family: 'Inter', sans-serif;
        color: #5a6c7d;
        font-size: 1rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .employee-info {
        background: rgba(52, 152, 219, 0.1);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid #3498db;
    }

    .employee-name {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }

    .employee-label {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 0.85rem;
        font-weight: 500;
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .status-rejected {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        box-shadow: 0 4px 8px rgba(231, 76, 60, 0.3);
    }

    .status-to_modify {
        background: linear-gradient(135deg, #e67e22, #d35400);
        color: white;
        box-shadow: 0 4px 8px rgba(230, 126, 34, 0.3);
    }

    .status-pending {
        background: linear-gradient(135deg, #f39c12, #e67e22);
        color: white;
        box-shadow: 0 4px 8px rgba(243, 156, 18, 0.3);
    }

    .status-approved_by_responsable {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
        box-shadow: 0 4px 8px rgba(39, 174, 96, 0.3);
    }

    .status-launched {
        background: linear-gradient(135deg, #9b59b6, #8e44ad);
        color: white;
        box-shadow: 0 4px 8px rgba(155, 89, 182, 0.3);
    }

    .status-approved_by_director {
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        color: white;
        box-shadow: 0 4px 8px rgba(39, 174, 96, 0.3);
    }

    .status-received {
        background: linear-gradient(135deg, #1abc9c, #16a085);
        color: white;
        box-shadow: 0 4px 8px rgba(26, 188, 156, 0.3);
    }

    .status-total_reception {
        background: linear-gradient(135deg, #16a085, #1abc9c);
        color: white;
        box-shadow: 0 4px 8px rgba(26, 188, 156, 0.3);
    }

    .status-closed {
        background: linear-gradient(135deg, #34495e, #2c3e50);
        color: white;
        box-shadow: 0 4px 8px rgba(52, 73, 94, 0.3);
    }

    .status-badge:hover {
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }

    /* Progress Bar for Reception */
    .progress-container {
        background: rgba(255, 255, 255, 0.8);
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 1rem;
        border: 2px solid rgba(26, 188, 156, 0.2);
    }

    .progress-modern {
        height: 12px;
        background: rgba(0, 0, 0, 0.1);
        border-radius: 25px;
        overflow: hidden;
        position: relative;
        margin-bottom: 1rem;
    }

    .progress-bar-modern {
        height: 100%;
        border-radius: 25px;
        transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .progress-bar-modern::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        animation: progressShine 2s infinite;
    }

    @keyframes progressShine {
        0% { left: -100%; }
        100% { left: 100%; }
    }

    .progress-0 { background: linear-gradient(135deg, #95a5a6, #7f8c8d); }
    .progress-low { background: linear-gradient(135deg, #e74c3c, #c0392b); }
    .progress-medium { background: linear-gradient(135deg, #f39c12, #e67e22); }
    .progress-high { background: linear-gradient(135deg, #27ae60, #2ecc71); }

    .progress-text {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        text-align: center;
        margin-bottom: 0.5rem;
        color: #2c3e50;
    }

    .progress-details {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        color: #6c757d;
        text-align: center;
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
        color: #ff3535;
        transform: translateY(-2px);
    }

    .pagination .active span {
        background: linear-gradient(135deg, #ff0000, #ff3535);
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

    /* Animations */
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInCard {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        position: relative;
        z-index: 2;
    }

    .empty-icon {
        font-size: 4rem;
        color: rgba(255, 255, 255, 0.3);
        margin-bottom: 1rem;
    }

    .empty-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 0.5rem;
    }

    .empty-subtitle {
        font-family: 'Inter', sans-serif;
        color: rgba(255, 255, 255, 0.6);
        font-size: 1.1rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .page-title {
            font-size: 2.5rem;
        }

        .stats-container {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .stat-card {
            padding: 1.5rem;
        }

        .stat-number {
            font-size: 2rem;
        }

        .request-card {
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .request-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .filter-tabs {
            justify-content: flex-start;
            overflow-x: auto;
            padding-bottom: 0.5rem;
        }

        .filter-tab {
            white-space: nowrap;
            flex-shrink: 0;
        }
    }

    /* Loading Animation */
    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Hover Effects */
    .request-card:hover .request-title {
        color: #ff9d00;
        transition: color 0.3s ease;
    }

    .request-card:hover .status-badge {
        transform: scale(1.05);
    }

    /* Pulse Animation for Active Status */
    .status-pending {
        animation: statusPulse 2s ease-in-out infinite;
    }

    @keyframes statusPulse {
        0%, 100% {
            box-shadow: 0 4px 8px rgba(243, 156, 18, 0.3);
        }
        50% {
            box-shadow: 0 8px 16px rgba(243, 156, 18, 0.5), 0 0 20px rgba(243, 156, 18, 0.3);
        }
    }
</style>
@endsection

@section('content')
<div class="status-container">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">État des Demandes</h1>
            <p class="page-subtitle">Suivez le statut de toutes les demandes de votre département</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-container">
            <div class="stat-card pending">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number">{{ $stats['pending'] }}</div>
                <div class="stat-label">En attente</div>
                <div class="stat-change neutral">
                    <i class="fas fa-minus"></i>
                    <span>{{ $total > 0 ? round(($stats['pending'] / $total) * 100, 1) : 0 }}%</span>
                </div>
            </div>

            <div class="stat-card approved_by_responsable">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number">{{ $stats['approved_by_responsable'] }}</div>
                <div class="stat-label">Accepté par responsable</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>{{ $total > 0 ? round(($stats['approved_by_responsable'] / $total) * 100, 1) : 0 }}%</span>
                </div>
            </div>

            <div class="stat-card launched">
                <div class="stat-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <div class="stat-number">{{ $stats['launched'] }}</div>
                <div class="stat-label">Lancé par service d'achat</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>{{ $total > 0 ? round(($stats['launched'] / $total) * 100, 1) : 0 }}%</span>
                </div>
            </div>

            <div class="stat-card approved_by_director">
                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-number">{{ $stats['approved_by_director'] }}</div>
                <div class="stat-label">Accepté par directeur</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>{{ $total > 0 ? round(($stats['approved_by_director'] / $total) * 100, 1) : 0 }}%</span>
                </div>
            </div>

            <div class="stat-card received">
                <div class="stat-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <div class="stat-number">{{ $stats['received'] }}</div>
                <div class="stat-label">Réception en cours</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i>
                    <span>{{ $total > 0 ? round(($stats['received'] / $total) * 100, 1) : 0 }}%</span>
                </div>
            </div>

            <div class="stat-card total_reception">
                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-number">{{ $stats['total_reception'] }}</div>
                <div class="stat-label">Réception totale</div>
                <div class="stat-change positive">
                    <i class="fas fa-check"></i>
                    <span>{{ $total > 0 ? round(($stats['total_reception'] / $total) * 100, 1) : 0 }}%</span>
                </div>
            </div>

            <div class="stat-card closed">
                <div class="stat-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <div class="stat-number">{{ $stats['closed'] }}</div>
                <div class="stat-label">Clôturé</div>
                <div class="stat-change positive">
                    <i class="fas fa-check"></i>
                    <span>{{ $total > 0 ? round(($stats['closed'] / $total) * 100, 1) : 0 }}%</span>
                </div>
            </div>

            @if($stats['to_modify'] > 0)
            <div class="stat-card to_modify">
                <div class="stat-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <div class="stat-number">{{ $stats['to_modify'] }}</div>
                <div class="stat-label">À modifier</div>
                <div class="stat-change negative">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>{{ $total > 0 ? round(($stats['to_modify'] / $total) * 100, 1) : 0 }}%</span>
                </div>
            </div>
            @endif

            @if($stats['rejected'] > 0)
            <div class="stat-card rejected">
                <div class="stat-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-number">{{ $stats['rejected'] }}</div>
                <div class="stat-label">Refusé</div>
                <div class="stat-change negative">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>{{ $total > 0 ? round(($stats['rejected'] / $total) * 100, 1) : 0 }}%</span>
                </div>
            </div>
            @endif
        </div>

        <!-- Filters -->
        <div class="filters-container">
            <div class="filter-tabs">
                <div class="filter-tab all active" onclick="filterByStatus('all')">
                    <span><i class="fas fa-list me-2"></i>Toutes ({{ $total }})</span>
                </div>
                <div class="filter-tab pending" onclick="filterByStatus('pending')">
                    <span><i class="fas fa-clock me-2"></i>En attente ({{ $stats['pending'] }})</span>
                </div>
                <div class="filter-tab approved_by_responsable" onclick="filterByStatus('approved_by_responsable')">
                    <span><i class="fas fa-check-circle me-2"></i>Accepté par responsable ({{ $stats['approved_by_responsable'] }})</span>
                </div>
                <div class="filter-tab launched" onclick="filterByStatus('launched')">
                    <span><i class="fas fa-rocket me-2"></i>Lancé par service d'achat ({{ $stats['launched'] }})</span>
                </div>
                <div class="filter-tab approved_by_director" onclick="filterByStatus('approved_by_director')">
                    <span><i class="fas fa-user-check me-2"></i>Accepté par directeur ({{ $stats['approved_by_director'] }})</span>
                </div>
                <div class="filter-tab received" onclick="filterByStatus('received')">
                    <span><i class="fas fa-box-open me-2"></i>Réception en cours ({{ $stats['received'] }})</span>
                </div>
                <div class="filter-tab total_reception" onclick="filterByStatus('total_reception')">
                    <span><i class="fas fa-box me-2"></i>Réception totale ({{ $stats['total_reception'] }})</span>
                </div>
                <div class="filter-tab closed" onclick="filterByStatus('closed')">
                    <span><i class="fas fa-lock me-2"></i>Clôturé ({{ $stats['closed'] }})</span>
                </div>
                @if($stats['to_modify'] > 0)
                <div class="filter-tab to_modify" onclick="filterByStatus('to_modify')">
                    <span><i class="fas fa-edit me-2"></i>À modifier ({{ $stats['to_modify'] }})</span>
                </div>
                @endif
                @if($stats['rejected'] > 0)
                <div class="filter-tab rejected" onclick="filterByStatus('rejected')">
                    <span><i class="fas fa-times-circle me-2"></i>Refusé ({{ $stats['rejected'] }})</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Requests Grid -->
        <div class="requests-grid" id="requestsGrid">
            @forelse($demandes as $demande)
                <div class="request-card status-{{ $demande->statut }}" data-status="{{ $demande->statut }}">
                    <div class="request-header">
                        <span class="request-id">
                            <i class="fas fa-hashtag me-1"></i>{{ $demande->id }}
                        </span>
                        <span class="request-date">
                            <i class="fas fa-calendar-alt me-1"></i>{{ \Carbon\Carbon::parse($demande->date_demande)->format('d/m/Y') }}
                        </span>
                    </div>

                    <h3 class="request-title">
                        <i class="fas fa-tag me-2"></i>{{ $demande->titre }}
                    </h3>

                    <p class="request-description">
                        {{ $demande->description_besoins }}
                    </p>

                    <div class="employee-info">
                        <div class="employee-name">
                            <i class="fas fa-user me-2"></i>{{ $demande->Utilisateur->prenom ?? 'N/A' }} {{ $demande->Utilisateur->nom ?? 'N/A' }}
                        </div>
                        <div class="employee-label">Demandeur</div>
                    </div>

                    <div class="status-container">
                        @if($demande->statut == -1)
                            <span class="status-badge status-rejected">
                                <i class="fas fa-times-circle me-2"></i>Refusé
                            </span>
                        @elseif($demande->statut == 0)
                            <span class="status-badge status-to_modify">
                                <i class="fas fa-edit me-2"></i>À modifier
                            </span>
                        @elseif($demande->statut == 1)
                            <span class="status-badge status-pending">
                                <i class="fas fa-clock me-2"></i>En attente
                            </span>
                        @elseif($demande->statut == 2)
                            <span class="status-badge status-approved_by_responsable">
                                <i class="fas fa-check-circle me-2"></i>Accepté par responsable
                            </span>
                        @elseif($demande->statut == 3)
                            <span class="status-badge status-launched">
                                <i class="fas fa-rocket me-2"></i>Lancé par service d'achat
                            </span>
                        @elseif($demande->statut == 4)
                            <span class="status-badge status-approved_by_director">
                                <i class="fas fa-user-check me-2"></i>Accepté par directeur - Fournisseur : {{ $demande->DemandeServiceAchat->fournisseur->nom ?? 'N/A' }}
                            </span>
                        @elseif($demande->statut == 5)
                            @if($demande->Reception && $demande->DemandeServiceAchat)
                                @php
                                    $quantiteRecue = $demande->Reception->quantite_recue ?? 0;
                                    $quantiteTotale = $demande->DemandeServiceAchat->quantite ?? 1;
                                    $pourcentage = $quantiteTotale > 0 ? intval(($quantiteRecue * 100) / $quantiteTotale) : 0;
                                @endphp
                                @if($demande->Reception->reception_finale == 1)
                                    <span class="status-badge status-total_reception">
                                        <i class="fas fa-box me-2"></i>Réception totale
                                    </span>
                                @else
                                    <div class="progress-container">
                                        <div class="progress-text"> Réception en cours - {{ $pourcentage }}%</div>
                                        <div class="progress-modern">
                                            <div class="progress-bar-modern
                                                @if($pourcentage == 0) progress-0
                                                @elseif($pourcentage < 50) progress-low
                                                @elseif($pourcentage < 100) progress-medium
                                                @else progress-high @endif"
                                                style="width: {{ $pourcentage }}%">
                                            </div>
                                        </div>
                                        <div class="progress-details">{{ $quantiteRecue }}/{{ $quantiteTotale }} unités reçues</div>
                                    </div>
                                @endif
                            @else
                                <span class="status-badge status-approved_by_director">
                                    <i class="fas fa-user-check me-2"></i>Accepté par directeur
                                </span>
                            @endif
                        @elseif($demande->statut == 6)
                            <span class="status-badge status-total_reception">
                                <i class="fas fa-box me-2"></i>Réception totale
                            </span>
                        @elseif($demande->statut == 7)
                            <span class="status-badge status-closed">
                                <i class="fas fa-lock me-2"></i>Clôturé
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h2 class="empty-title">Aucune demande trouvée</h2>
                    <p class="empty-subtitle">Aucune demande n'a été trouvée pour votre département</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="pagination-container">
            {{ $demandes->onEachSide(1)->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

@section('scripts')
<script>
// Fonction de filtrage avec mise à jour de l'URL
function filterByStatus(status) {
    // Mettre à jour les onglets actifs
    const filterTabs = document.querySelectorAll('.filter-tab');
    filterTabs.forEach(tab => tab.classList.remove('active'));

    const activeTab = document.querySelector(`.filter-tab.${status}`);
    if (activeTab) {
        activeTab.classList.add('active');
    }

    // Mettre à jour l'URL avec le paramètre de statut
    const url = new URL(window.location);
    if (status === 'all') {
        url.searchParams.delete('status');
    } else {
        url.searchParams.set('status', status);
    }
    window.history.pushState({}, '', url);

    // Obtenir toutes les cartes
    const allCards = document.querySelectorAll('.request-card');
    const requestsGrid = document.getElementById('requestsGrid');

    // Supprimer le message "aucune demande" existant
    const existingMessage = requestsGrid.querySelector('.no-results-message');
    if (existingMessage) {
        existingMessage.remove();
    }

    let visibleCount = 0;

    // Filtrer les cartes
    allCards.forEach(card => {
        const cardStatus = card.getAttribute('data-status');
        let shouldShow = false;

        if (status === 'all') {
            shouldShow = true;
        } else if (status === 'pending' && cardStatus === '1') {
            shouldShow = true;
        } else if (status === 'approved_by_responsable' && cardStatus === '2') {
            shouldShow = true;
        } else if (status === 'launched' && cardStatus === '3') {
            shouldShow = true;
        } else if (status === 'approved_by_director' && cardStatus === '4') {
            shouldShow = true;
        } else if (status === 'received' && cardStatus === '5') {
            shouldShow = true;
        } else if (status === 'total_reception' && cardStatus === '6') {
            shouldShow = true;
        } else if (status === 'closed' && cardStatus === '7') {
            shouldShow = true;
        } else if (status === 'to_modify' && cardStatus === '0') {
            shouldShow = true;
        } else if (status === 'rejected' && cardStatus === '-1') {
            shouldShow = true;
        }

        if (shouldShow) {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    // Afficher un message si aucune demande trouvée
    if (visibleCount === 0) {
        const statusLabels = {
            'pending': 'en attente',
            'approved_by_responsable': 'accepté par responsable',
            'launched': 'lancé par service d\'achat',
            'approved_by_director': 'accepté par directeur',
            'received': 'réception en cours',
            'total_reception': 'réception totale',
            'closed': 'clôturé',
            'to_modify': 'à modifier',
            'rejected': 'refusé'
        };

        const label = statusLabels[status] || '';
        const message = document.createElement('div');
        message.className = 'no-results-message';
        message.style.cssText = `
            text-align: center;
            padding: 3rem 2rem;
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
        `;
        message.innerHTML = `
            <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <h3 style="margin-bottom: 0.5rem; color: rgba(255, 255, 255, 0.8);">Aucune demande ${label}</h3>
            <p>Il n'y a actuellement aucune demande avec ce statut.</p>
        `;
        requestsGrid.appendChild(message);
    }
}

// Initialisation
document.addEventListener('DOMContentLoaded', function() {
    // Activer l'onglet correspondant au paramètre 'status' dans l'URL
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status') || 'all';
    filterByStatus(status);
});
</script>
@endsection
```

