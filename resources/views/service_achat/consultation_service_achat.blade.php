@extends('layouts.service_achat')

@section('title', 'Consultation des Demandes - Service Achat')

@section('styles')
<style>
    body {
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
        background: linear-gradient(135deg, #ff0000, #ff6b35);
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
        background: linear-gradient(135deg, #ff0000, #ff6b35);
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

    /* Ultra Modern Modal Styles */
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
        line-height: 1.2;
    }

    .modal-subtitle-modern {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        margin: 0;
        opacity: 0.9;
        font-weight: 400;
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
        transition: all 0.2s ease;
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
        letter-spacing: 0.5px;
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

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .modern-label {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        font-weight: 600;
        color: #2c3e50;
    }

    .modern-input,
    .modern-select,
    .modern-textarea {
        padding: 0.75rem;
        border: 1px solid #e1e5e9;
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        background: white;
    }

    .modern-input:focus,
    .modern-select:focus,
    .modern-textarea:focus {
        outline: none;
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255, 0, 0, 0.1);
    }

    .input-with-suffix {
        position: relative;
        display: flex;
    }

    .input-suffix {
        background: #f8f9fa;
        border: 1px solid #e1e5e9;
        border-left: none;
        border-radius: 0 8px 8px 0;
        padding: 0.75rem;
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        font-weight: 600;
        color: #6c757d;
        display: flex;
        align-items: center;
    }

    .file-upload-area {
        border: 2px dashed #e1e5e9;
        border-radius: 8px;
        padding: 1rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
        position: relative;
    }

    .file-upload-area:hover {
        border-color: #ff0000;
        background: rgba(255, 0, 0, 0.02);
    }

    .modern-file-input {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .file-upload-text {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        color: #6c757d;
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
    }

    .file-upload-text i {
        font-size: 1.5rem;
        color: #ff0000;
    }

    .add-file-btn {
        background: none;
        border: 1px solid #e1e5e9;
        border-radius: 6px;
        padding: 0.5rem 1rem;
        font-family: 'Inter', sans-serif;
        font-size: 0.8rem;
        color: #6c757d;
        cursor: pointer;
        margin-top: 0.5rem;
        transition: all 0.2s ease;
    }

    .add-file-btn:hover {
        border-color: #ff0000;
        color: #ff0000;
    }

    /* Style pour les fichiers supplémentaires */
    .additional-file {
        border: 1px solid #e1e5e9;
        border-radius: 8px;
        padding: 0.75rem;
        margin-bottom: 0.5rem;
        background: #f8f9fa;
        transition: all 0.2s ease;
    }

    .additional-file .file-upload-area {
        border-style: solid;
        border-color: #d1d5db;
        background: white;
        margin-bottom: 0.5rem;
    }

    .additional-file .add-file-btn {
        background: #dc3545 !important;
        color: white !important;
        border: none !important;
        margin-top: 0 !important;
    }

    .additional-file .add-file-btn:hover {
        background: #c82333 !important;
        color: white !important;
        border: none !important;
        transform: translateY(-1px);
    }

    /* Éviter les gaps lors de la suppression */
    .form-group.full-width {
        display: flex;
        flex-direction: column;
        gap: 0;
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
        transition: all 0.2s ease;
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
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 12px rgba(255, 0, 0, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(255, 0, 0, 0.4);
    }

    /* Modal Responsive */
    @media (max-width: 768px) {
        .modal-dialog {
            margin: 1rem;
            max-width: calc(100% - 2rem) !important;
        }

        .modal-header-modern {
            padding: 1rem;
        }

        .modal-title-modern {
            font-size: 1.1rem;
        }

        .modal-body-modern {
            padding: 1rem;
        }

        .info-grid {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }

        .modern-form {
            padding: 1rem;
        }

        .modal-footer-modern {
            flex-direction: column;
            gap: 0.5rem;
        }

        .btn-cancel,
        .btn-submit {
            width: 100%;
            justify-content: center;
        }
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
        background: linear-gradient(90deg, #ff0000, #ff6b35);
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
        background: linear-gradient(135deg, #ff0000, #ff6b35);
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
        <h1 class="page-title">Consultation des Demandes</h1>
        <p class="page-subtitle">Gérez et traitez les demandes d'achat en attente</p>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <div class="filter-card">
            <form method="GET" action="{{ route('service_achat_consultation') }}" class="filter-form">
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
                    <a href="{{ route('service_achat_consultation') }}" class="reset-btn">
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
                </div>

                <div class="card-footer">
                    <span class="status-badge
                        @if($demande->statut == 'En attente') status-pending
                        @elseif($demande->statut == 'Approuvé') status-approved
                        @else status-rejected
                        @endif">
                        @if($demande->statut == 'En attente')
                            <i class="fas fa-clock"></i>
                        @elseif($demande->statut == 'Approuvé')
                            <i class="fas fa-check-circle"></i>
                        @else
                            <i class="fas fa-times-circle"></i>
                        @endif
                        {{ $demande->statut }}
                    </span>

                    <button type="button" class="action-btn" data-bs-toggle="modal" data-bs-target="#demandeModal{{ $demande->id }}">
                        <i class="fas fa-cog"></i>
                        Traiter
                    </button>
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
                    <i class="fas fa-inbox"></i>
                </div>
                <div class="empty-title">Aucune demande trouvée</div>
                <div class="empty-text">Il n'y a actuellement aucune demande d'achat à traiter.</div>
            </div>
        </div>
    @endif
</div>

<!-- Ultra Modern Modals -->
@foreach($demandes as $demande)
<div class="modal fade" id="demandeModal{{ $demande->id }}" tabindex="-1" aria-labelledby="demandeModalLabel{{ $demande->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
        <div class="modal-content modern-modal">
            <!-- Header -->
            <div class="modal-header-modern">
                <div class="modal-header-content">
                    <div class="modal-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="modal-title-section">
                        <h1 class="modal-title-modern" id="demandeModalLabel{{ $demande->id }}">
                            Demande #{{ $demande->id }}
                        </h1>
                        <p class="modal-subtitle-modern">{{ $demande->titre }}</p>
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
                        <span class="info-label">Description</span>
                        <div class="info-value" style="max-height: 200px; overflow-y: auto; padding: 10px; background: #f8f9fa; border-radius: 8px; border: 1px solid #e9ecef;">
                            {{ $demande->description_besoins }}
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Date</span>
                        <span class="info-value">{{ \Carbon\Carbon::parse($demande->date_demande)->format('d/m/Y') }}</span>
                    </div>
                </div>

                <!-- Form -->
                <form action="{{ route('service_achat_demande') }}" method="POST" enctype="multipart/form-data" class="modern-form">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="modern-label">Produit</label>
                            <input type="text" name="nom_produit" class="modern-input" required placeholder="Nom du produit">
                        </div>

                        <div class="form-group">
                            <label class="modern-label">Quantité</label>
                            <input type="number" name="quantite" class="modern-input" required min="1" placeholder="Qté">
                        </div>

                        <div class="form-group">
                            <label class="modern-label">Prix unitaire</label>
                            <div class="input-with-suffix">
                                <input type="number" name="prix" class="modern-input" required step="0.01" min="0" placeholder="0.00">
                                <span class="input-suffix">DHS</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="modern-label">Fournisseur</label>
                            <select name="fournisseur_id" class="modern-select" required>
                                <option value="">Choisir...</option>
                                @foreach ($fournisseurs as $fournisseur)
                                    <option value="{{ $fournisseur->id }}">{{ $fournisseur->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label class="modern-label">Justificatifs PDF</label>
                        <div class="file-upload-area" id="justificatifs-container-{{ $demande->id }}">
                            <input type="file" name="justificatifs[]" class="modern-file-input" accept="application/pdf">
                            <div class="file-upload-text">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Glisser un PDF ou cliquer</span>
                            </div>
                        </div>
                        <button type="button" class="add-file-btn" onclick="addJustificatifInput({{ $demande->id }})" data-demande-id="{{ $demande->id }}">
                            <i class="fas fa-plus"></i> Ajouter un fichier
                        </button>
                    </div>

                    <div class="form-group full-width">
                        <label class="modern-label">Commentaire</label>
                        <textarea name="commentaire" class="modern-textarea" rows="3" placeholder="Vos observations..."></textarea>
                    </div>

                    <input type="hidden" name="demande_id" value="{{ $demande->id }}">

                    <!-- Footer -->
                    <div class="modal-footer-modern">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                            Annuler
                        </button>
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-check"></i>
                            Valider
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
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

    /* Modal animations */
    .modal.fade .modal-dialog {
        transform: scale(0.8) translateY(-50px);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .modal.show .modal-dialog {
        transform: scale(1) translateY(0);
    }

    /* Button hover effects */
    .btn:hover {
        transform: translateY(-2px);
    }
</style>

<script>
    // Modern function to add file inputs
    function addJustificatifInput(id) {
        console.log('Tentative d\'ajout de fichier pour ID:', id);

        // Méthode plus robuste : trouver le bouton qui a été cliqué
        const modal = document.getElementById(`demandeModal${id}`);
        if (!modal) {
            console.error('Modal non trouvé pour ID:', id);
            return;
        }

        const addButton = modal.querySelector('.add-file-btn');
        if (!addButton) {
            console.error('Bouton d\'ajout non trouvé');
            return;
        }

        const parentContainer = addButton.parentNode;
        console.log('Conteneur parent trouvé:', parentContainer);

        // Créer le wrapper principal pour ce fichier
        const fileWrapper = document.createElement('div');
        fileWrapper.className = 'additional-file';
        fileWrapper.style.opacity = '0';
        fileWrapper.style.transform = 'translateY(10px)';
        fileWrapper.style.transition = 'all 0.2s ease';
        fileWrapper.style.marginBottom = '0.5rem';

        // Créer la zone d'upload
        const uploadArea = document.createElement('div');
        uploadArea.className = 'file-upload-area';
        uploadArea.style.position = 'relative';
        uploadArea.style.marginBottom = '0.5rem';

        // Créer l'input file
        const input = document.createElement('input');
        input.type = 'file';
        input.name = 'justificatifs[]';
        input.accept = 'application/pdf';
        input.className = 'modern-file-input';

        // Créer le texte d'upload
        const uploadText = document.createElement('div');
        uploadText.className = 'file-upload-text';
        uploadText.innerHTML = `
            <i class="fas fa-file-pdf"></i>
            <span>Fichier PDF supplémentaire</span>
        `;

        // Créer le bouton de suppression
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'add-file-btn';
        removeBtn.style.background = '#dc3545';
        removeBtn.style.color = 'white';
        removeBtn.style.border = 'none';
        removeBtn.style.width = '100%';
        removeBtn.innerHTML = '<i class="fas fa-times"></i> Supprimer ce fichier';

        // Fonction de suppression qui cible le bon wrapper
        removeBtn.onclick = function() {
            console.log('Suppression du fichier');
            fileWrapper.style.opacity = '0';
            fileWrapper.style.transform = 'translateY(-10px)';
            fileWrapper.style.marginBottom = '0';
            setTimeout(() => {
                if (fileWrapper.parentNode) {
                    fileWrapper.parentNode.removeChild(fileWrapper);
                }
            }, 200);
        };

        // Assembler les éléments dans le bon ordre
        uploadArea.appendChild(input);
        uploadArea.appendChild(uploadText);

        fileWrapper.appendChild(uploadArea);
        fileWrapper.appendChild(removeBtn);

        // Insérer le nouveau fichier juste avant le bouton "Ajouter un fichier"
        parentContainer.insertBefore(fileWrapper, addButton);
        console.log('Fichier ajouté avec succès');

        // Animation d'apparition
        setTimeout(() => {
            fileWrapper.style.opacity = '1';
            fileWrapper.style.transform = 'translateY(0)';
        }, 10);
    }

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

        // Animation pour la pagination
        const paginationLinks = document.querySelectorAll('.pagination a');
        paginationLinks.forEach(link => {
            link.style.transition = 'all 0.3s ease';
            link.addEventListener('mouseenter', () => {
                if (!link.parentElement.classList.contains('active') && 
                    !link.parentElement.classList.contains('disabled')) {
                    link.style.transform = 'translateY(-3px)';
                }
            });
            link.addEventListener('mouseleave', () => {
                if (!link.parentElement.classList.contains('active') && 
                    !link.parentElement.classList.contains('disabled')) {
                    link.style.transform = 'translateY(0)';
                }
            });
        });

        // Enhanced modal interactions
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.addEventListener('shown.bs.modal', function() {
                const firstInput = modal.querySelector('input[type="text"]');
                if (firstInput) {
                    firstInput.focus();
                }
            });
        });

        // Real-time validation
        const priceInputs = document.querySelectorAll('input[name="prix"]');
        priceInputs.forEach(input => {
            input.addEventListener('input', function() {
                const value = parseFloat(this.value);
                if (value < 0) {
                    this.style.borderColor = '#e74c3c';
                    this.style.boxShadow = '0 0 0 4px rgba(231, 76, 60, 0.15)';
                } else if (value > 0) {
                    this.style.borderColor = '#27ae60';
                    this.style.boxShadow = '0 0 0 4px rgba(39, 174, 96, 0.15)';
                } else {
                    this.style.borderColor = '#e9ecef';
                    this.style.boxShadow = 'none';
                }
            });
        });

        // Auto-calculate total
        document.querySelectorAll('form').forEach(form => {
            const quantiteInput = form.querySelector('input[name="quantite"]');
            const prixInput = form.querySelector('input[name="prix"]');

            if (quantiteInput && prixInput) {
                function calculateTotal() {
                    const quantite = parseFloat(quantiteInput.value) || 0;
                    const prix = parseFloat(prixInput.value) || 0;
                    const total = quantite * prix;

                    let totalDisplay = form.querySelector('.total-display');
                    if (!totalDisplay && total > 0) {
                        totalDisplay = document.createElement('div');
                        totalDisplay.className = 'total-display mt-3 p-3';
                        totalDisplay.style.background = 'linear-gradient(135deg, #667eea, #764ba2)';
                        totalDisplay.style.color = 'white';
                        totalDisplay.style.borderRadius = '12px';
                        totalDisplay.style.fontWeight = '600';
                        totalDisplay.style.textAlign = 'center';
                        totalDisplay.style.fontFamily = "'Poppins', sans-serif";
                        totalDisplay.style.fontSize = '1.1rem';
                        prixInput.closest('.col-md-6').appendChild(totalDisplay);
                    }

                    if (totalDisplay) {
                        if (total > 0) {
                            totalDisplay.innerHTML = `<i class="fas fa-calculator me-2"></i>Total: ${total.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2})} DHS`;
                            totalDisplay.style.display = 'block';
                        } else {
                            totalDisplay.style.display = 'none';
                        }
                    }
                }

                quantiteInput.addEventListener('input', calculateTotal);
                prixInput.addEventListener('input', calculateTotal);
            }
        });

        // Form submission enhancement
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Traitement en cours...';
                    submitBtn.disabled = true;
                    submitBtn.style.opacity = '0.7';
                }
            });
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