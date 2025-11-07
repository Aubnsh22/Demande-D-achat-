@extends('layouts.master_responsable')

@section('title', 'Consulter les Demandes - ProcureFlowr')

@section('styles')
<style>
    body{
        
    }
    .consultation-container {
        min-height: 100vh;
        overflow: hidden;
        padding-top: 140px;
    }

    .consultation-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgb(255, 0, 0)"/></pattern></defs><rect width="200" height="200" fill="url(%23dots)"/></svg>');
        
        z-index: 1;
    }

    .page-header {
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
    }

    .page-subtitle {
        font-family: 'Inter', sans-serif;
        color: rgba(255, 0, 0, 0.9);
        font-size: 1.2rem;
        font-weight: 400;
        letter-spacing: -0.01em;
    }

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
        animation: slideInUp 0.6s ease-out forwards;
        opacity: 0;
        transform: translateY(30px);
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
        background: linear-gradient(90deg, #ff0000, #ff3535);
        border-radius: 20px 20px 0 0;
    }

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
        color: #ff0000;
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

    .action-buttons {
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .validate-btn {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(39, 174, 96, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .validate-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(39, 174, 96, 0.4);
        color: white;
    }

    .validate-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .validate-btn:hover::before {
        left: 100%;
    }

    .return-btn {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(231, 76, 60, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .return-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(231, 76, 60, 0.4);
        color: white;
    }

    .return-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .return-btn:hover::before {
        left: 100%;
    }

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
    }

    .status-pending {
        background: linear-gradient(135deg, #f31212, #e62222);
        color: white;
        box-shadow: 0 4px 8px rgba(243, 156, 18, 0.3);
    }

    .status-approved {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
        box-shadow: 0 4px 8px rgba(39, 174, 96, 0.3);
    }

    .status-launched {
        background: linear-gradient(135deg, #9b59b6, #8e44ad);
        color: white;
        box-shadow: 0 4px 8px rgba(155, 89, 182, 0.3);
    }

    .status-rejected {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        box-shadow: 0 4px 8px rgba(231, 76, 60, 0.3);
    }

    .status-received {
        background: linear-gradient(135deg, #1abc9c, #16a085);
        color: white;
        box-shadow: 0 4px 8px rgba(26, 188, 156, 0.3);
    }

    .status-closed {
        background: linear-gradient(135deg, #34495e, #2c3e50);
        color: white;
        box-shadow: 0 4px 8px rgba(52, 73, 94, 0.3);
    }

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

        .request-card {
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .request-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .action-buttons {
            flex-direction: column;
            width: 100%;
        }

        .validate-btn, .return-btn {
            width: 100%;
            justify-content: center;
        }

        .search-form {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .search-group {
            margin-bottom: 1rem;
        }

        .results-info {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
    }

    /* Search and Filter Styles */
    .search-filter-container {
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
        animation: slideInUp 0.6s ease-out;
    }

    .search-filter-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ff0000, #ff6b35);
        border-radius: 20px 20px 0 0;
    }

    .search-form {
        display: grid;
        grid-template-columns: 1fr auto auto;
        gap: 1rem;
        align-items: end;
    }

    .search-group {
        position: relative;
    }

    .search-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        display: block;
    }

    .search-input {
        width: 100%;
        padding: 0.875rem 1rem 0.875rem 2.5rem;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        color: #2c3e50;
        background: rgba(255, 255, 255, 0.8);
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255, 157, 0, 0.1);
        background: rgba(255, 255, 255, 0.95);
    }

    .search-icon {
        position: absolute;
        left: 0.875rem;
        bottom: 0.875rem;
        color: #6c757d;
        font-size: 1rem;
    }

    .filter-select {
        padding: 0.875rem 1rem;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        color: #2c3e50;
        background: rgba(255, 255, 255, 0.8);
        transition: all 0.3s ease;
        min-width: 150px;
    }

    .filter-select:focus {
        outline: none;
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255, 157, 0, 0.1);
        background: rgba(255, 255, 255, 0.95);
    }

    .search-btn {
        padding: 0.875rem 1.5rem;
        background: linear-gradient(135deg, #ff0000, #ff3535);
        color: white;
        border: none;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 8px rgba(255, 157, 0, 0.3);
    }

    .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(255, 157, 0, 0.4);
    }

    .reset-btn {
        padding: 0.875rem 1.5rem;
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        border: 2px solid rgba(108, 117, 125, 0.2);
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .reset-btn:hover {
        background: rgba(108, 117, 125, 0.2);
        color: #2c3e50;
        transform: translateY(-2px);
    }

    .results-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 0.9rem;
        position: relative;
        z-index: 2;
    }

    .results-count {
        font-weight: 600;
        color: #2c3e50;
    }

    .sort-links {
        display: flex;
        gap: 1rem;
    }

    .sort-link {
        color: #6c757d;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
    }

    .sort-link:hover, .sort-link.active {
        color: #ff9d00;
        background: rgba(255, 157, 0, 0.1);
    }

    /* Modal Styles */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .modal-overlay.show {
        display: flex;
        opacity: 1;
    }

    .modal-content {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border-radius: 24px;
        padding: 2.5rem;
        max-width: 500px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow:
            0 32px 64px rgba(0, 0, 0, 0.2),
            0 16px 32px rgba(0, 0, 0, 0.15),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(255, 255, 255, 0.3);
        position: relative;
        transform: scale(0.8) translateY(50px);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .modal-overlay.show .modal-content {
        transform: scale(1) translateY(0);
    }

    .modal-content::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ff9d00, #ff6b35);
        border-radius: 24px 24px 0 0;
    }

    .modal-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .modal-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        box-shadow: 0 12px 24px rgba(255, 157, 0, 0.3);
        animation: modalIconPulse 2s ease-in-out infinite;
    }

    .modal-icon i {
        font-size: 2.2rem;
        color: white;
    }

    @keyframes modalIconPulse {
        0%, 100% {
            box-shadow: 0 12px 24px rgba(255, 157, 0, 0.3);
            transform: scale(1);
        }
        50% {
            box-shadow: 0 16px 32px rgba(255, 157, 0, 0.5);
            transform: scale(1.05);
        }
    }

    .modal-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }

    .modal-subtitle {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 1rem;
        margin-bottom: 0;
        line-height: 1.5;
    }

    .modal-body {
        margin-bottom: 2rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.95rem;
        margin-bottom: 0.75rem;
        display: block;
    }

    .form-textarea {
        width: 100%;
        min-height: 120px;
        padding: 1rem;
        border: 2px solid #e9ecef;
        border-radius: 16px;
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        color: #2c3e50;
        background: rgba(255, 255, 255, 0.8);
        transition: all 0.3s ease;
        resize: vertical;
        line-height: 1.6;
    }

    .form-textarea:focus {
        outline: none;
        border-color: #ff9d00;
        box-shadow: 0 0 0 4px rgba(255, 157, 0, 0.1);
        background: rgba(255, 255, 255, 0.95);
    }

    .form-textarea::placeholder {
        color: #adb5bd;
        font-style: italic;
    }

    .character-count {
        text-align: right;
        font-family: 'Inter', sans-serif;
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 0.5rem;
    }

    .modal-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-modal-submit {
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 16px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 6px 12px rgba(255, 157, 0, 0.3);
        position: relative;
        overflow: hidden;
        min-width: 140px;
    }

    .btn-modal-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(255, 157, 0, 0.4);
    }

    .btn-modal-submit::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.6s;
    }

    .btn-modal-submit:hover::before {
        left: 100%;
    }

    .btn-modal-cancel {
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        border: 2px solid rgba(108, 117, 125, 0.2);
        padding: 1rem 2rem;
        border-radius: 16px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 140px;
    }

    .btn-modal-cancel:hover {
        background: rgba(108, 117, 125, 0.2);
        color: #2c3e50;
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(108, 117, 125, 0.2);
    }

    /* Responsive Modal */
    @media (max-width: 768px) {
        .modal-content {
            padding: 2rem;
            margin: 1rem;
            max-width: none;
            width: calc(100% - 2rem);
        }

        .modal-title {
            font-size: 1.6rem;
        }

        .modal-actions {
            flex-direction: column;
        }

        .btn-modal-submit,
        .btn-modal-cancel {
            width: 100%;
        }
    }

    /* Loading Animation */
    .btn-loading {
        position: relative;
        color: transparent !important;
    }

    .btn-loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 20px;
        height: 20px;
        margin: -10px 0 0 -10px;
        border: 2px solid transparent;
        border-top: 2px solid white;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>
@endsection

@section('content')
<div class="consultation-container">
    <div class="container">
        <!-- Messages Flash -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" style="background: linear-gradient(135deg, #27ae60, #2ecc71); color: white; border: none; border-radius: 15px; box-shadow: 0 8px 16px rgba(46, 204, 113, 0.3); margin-bottom: 2rem; margin-top: 2rem; font-family: 'Poppins', sans-serif; font-weight: 500; position: relative; z-index: 10;">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" style="background: linear-gradient(135deg, #e74c3c, #c0392b); color: white; border: none; border-radius: 15px; box-shadow: 0 8px 16px rgba(231, 76, 60, 0.3); margin-bottom: 2rem; margin-top: 2rem; font-family: 'Poppins', sans-serif; font-weight: 500; position: relative; z-index: 10;">
                <i class="fas fa-exclamation-triangle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="page-header">
            <h1 class="page-title">Demandes à Valider</h1>
            <p class="page-subtitle">Gérez les demandes d'achat de votre département</p>
        </div>

        <!-- Barre de recherche et filtres -->
        <div class="search-filter-container">
            <form method="GET" action="{{ route('responsable_consultation') }}" class="search-form">
                <div class="search-group">
                    <label for="search" class="search-label">
                        <i class="fas fa-search me-1"></i>Rechercher
                    </label>
                    <div style="position: relative;">
                        <i class="fas fa-search search-icon"></i>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="search-input"
                            placeholder="Rechercher par titre, description ou employé..."
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>

                <div>
                    <label for="sort" class="search-label">
                        <i class="fas fa-sort me-1"></i>Trier par date
                    </label>
                    <select name="sort" id="sort" class="filter-select">
                        <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>Plus récent</option>
                        <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>Plus ancien</option>
                    </select>
                </div>

                <div style="display: flex; gap: 0.5rem;">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('responsable_consultation') }}" class="reset-btn">
                        <i class="fas fa-undo me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Informations sur les résultats -->
        <div class="results-info">
            <div>
                <span class="results-count">{{ $demandes->count() }}</span>
                demande{{ $demandes->count() > 1 ? 's' : '' }} trouvée{{ $demandes->count() > 1 ? 's' : '' }}
                @if(request('search'))
                    pour "<strong>{{ request('search') }}</strong>"
                @endif
            </div>
            <div class="sort-links">
                <a href="{{ request()->fullUrlWithQuery(['sort' => 'desc']) }}"
                   class="sort-link {{ request('sort', 'desc') == 'desc' ? 'active' : '' }}">
                    <i class="fas fa-arrow-down me-1"></i>Plus récent
                </a>
                <a href="{{ request()->fullUrlWithQuery(['sort' => 'asc']) }}"
                   class="sort-link {{ request('sort') == 'asc' ? 'active' : '' }}">
                    <i class="fas fa-arrow-up me-1"></i>Plus ancien
                </a>
            </div>
        </div>

        <div class="requests-grid">
            @forelse($demandes->sortByDesc('id') as $demande)
                <div class="request-card">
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

                    <div class="employee-info">
                        <div class="employee-name">
                            <i class="fas fa-user me-2"></i>{{ $demande->Utilisateur->prenom ?? 'N/A' }} {{ $demande->Utilisateur->nom ?? 'N/A' }}
                        </div>
                        <div class="employee-label">Demandeur</div>
                    </div>

                    <div class="action-buttons">
                        <span class="status-badge status-pending">
                            <i class="fas fa-clock me-2"></i>En attente de validation
                        </span>

                        <button type="button" class="btn btn-info" onclick="showDescriptionModal({{ json_encode($demande->titre) }}, {{ json_encode($demande->description_besoins) }})">
                            <i class="fas fa-plus-circle me-1"></i>Voir plus
                        </button>

                        <form action="{{ route('responsable_validate', ['demande' => $demande->id]) }}" method="POST" style="display: inline;" onsubmit="showValidateLoading(this)">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="validate-btn">
                                <i class="fas fa-check"></i>Valider
                            </button>
                        </form>

                        <button type="button" class="return-btn" onclick="showReturnModal({{ $demande->id }}, '{{ $demande->titre }}', '{{ $demande->Utilisateur->prenom ?? 'N/A' }} {{ $demande->Utilisateur->nom ?? 'N/A' }}')">
                            <i class="fas fa-undo"></i>Retour
                        </button>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h2 class="empty-title">Aucune demande en attente</h2>
                    <p class="empty-subtitle">
                        Toutes les demandes de votre département ont été traitées.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal de Description -->
<div class="modal-overlay" id="descriptionModal">
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-icon">
                <i class="fas fa-align-left"></i>
            </div>
            <h2 class="modal-title">Description détaillée</h2>
            <p class="modal-subtitle" id="descriptionModalSubtitle">Voici la description complète de la demande</p>
        </div>

        <div class="modal-body">
            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-tag me-2"></i>Titre de la demande
                </label>
                <div class="form-control" id="descriptionModalTitle" style="background: rgba(255, 255, 255, 0.8); border: 2px solid #e9ecef; border-radius: 12px; padding: 1rem; font-weight: 600;">
                    <!-- Titre sera inséré ici -->
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fas fa-align-left me-2"></i>Description complète
                </label>
                <div class="form-textarea" id="descriptionModalContent" style="background: rgba(255, 255, 255, 0.8); border: 2px solid #e9ecef; border-radius: 12px; padding: 1rem; min-height: 200px; white-space: pre-wrap;">
                    <!-- Description sera insérée ici -->
                </div>
            </div>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn-modal-cancel" onclick="closeDescriptionModal()">
                <i class="fas fa-times me-2"></i>Fermer
            </button>
        </div>
    </div>
</div>

<!-- Modal de Retour -->
<div class="modal-overlay" id="returnModal">
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-icon">
                <i class="fas fa-edit"></i>
            </div>
            <h2 class="modal-title">Demande de Modification</h2>
            <p class="modal-subtitle">Indiquez les modifications nécessaires pour cette demande</p>
        </div>

        <div class="modal-body">
            <div class="mb-3">
                <strong>Demande :</strong> <span id="modalRequestTitle"></span><br>
                <strong>Employé :</strong> <span id="modalEmployeeName"></span>
            </div>

            <form id="returnForm" action="{{ route('responsable_retour_show') }}" method="POST">
                @csrf
                <input type="hidden" name="id" id="modalRequestId">

                <div class="form-group">
                    <label for="returnMessage" class="form-label">
                        <i class="fas fa-comment-alt me-2"></i>Message de modification
                    </label>
                    <textarea
                        name="message"
                        id="returnMessage"
                        class="form-textarea"
                        placeholder="Décrivez les modifications nécessaires pour cette demande d'achat..."
                        required
                        maxlength="500"
                        oninput="updateCharacterCount()"
                    ></textarea>
                    <div class="character-count">
                        <span id="charCount">0</span>/500 caractères
                    </div>
                </div>
            </form>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn-modal-cancel" onclick="closeReturnModal()">
                <i class="fas fa-times me-2"></i>Annuler
            </button>
            <button type="button" class="btn-modal-submit" onclick="submitReturnForm()">
                <i class="fas fa-paper-plane me-2"></i>Envoyer
            </button>
        </div>
    </div>
</div>

<script>
let currentRequestId = null;

function showReturnModal(requestId, requestTitle, employeeName) {
    currentRequestId = requestId;

    // Remplir les informations du modal
    document.getElementById('modalRequestId').value = requestId;
    document.getElementById('modalRequestTitle').textContent = requestTitle;
    document.getElementById('modalEmployeeName').textContent = employeeName;
    document.getElementById('returnMessage').value = '';
    document.getElementById('charCount').textContent = '0';

    // Afficher le modal avec animation
    const modal = document.getElementById('returnModal');
    modal.style.display = 'flex';

    // Forcer le reflow pour l'animation
    modal.offsetHeight;

    // Ajouter la classe show pour l'animation
    modal.classList.add('show');

    // Focus sur le textarea
    setTimeout(() => {
        document.getElementById('returnMessage').focus();
    }, 300);

    // Empêcher le scroll du body
    document.body.style.overflow = 'hidden';
}

function closeReturnModal() {
    const modal = document.getElementById('returnModal');

    // Retirer la classe show pour l'animation de fermeture
    modal.classList.remove('show');

    // Cacher le modal après l'animation
    setTimeout(() => {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }, 400);
}

function submitReturnForm() {
    const message = document.getElementById('returnMessage').value.trim();

    if (!message) {
        // Animation de secousse pour indiquer l'erreur
        const textarea = document.getElementById('returnMessage');
        textarea.style.borderColor = '#e74c3c';
        textarea.classList.add('shake');

        setTimeout(() => {
            textarea.classList.remove('shake');
            textarea.style.borderColor = '#e9ecef';
        }, 600);

        return;
    }

    // Animation de chargement
    const submitBtn = document.querySelector('.btn-modal-submit');
    submitBtn.classList.add('btn-loading');
    submitBtn.disabled = true;

    // Soumettre le formulaire
    setTimeout(() => {
        document.getElementById('returnForm').submit();
    }, 500);
}

function updateCharacterCount() {
    const textarea = document.getElementById('returnMessage');
    const charCount = document.getElementById('charCount');
    const currentLength = textarea.value.length;

    charCount.textContent = currentLength;

    // Changer la couleur selon la limite
    if (currentLength > 450) {
        charCount.style.color = '#e74c3c';
    } else if (currentLength > 400) {
        charCount.style.color = '#f39c12';
    } else {
        charCount.style.color = '#6c757d';
    }
}

// Fermer le modal en cliquant sur l'overlay
document.getElementById('returnModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeReturnModal();
    }
});

// Fermer le modal avec la touche Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('returnModal').classList.contains('show')) {
        closeReturnModal();
    }
});

// Animation de secousse pour les erreurs
const style = document.createElement('style');
style.textContent = `
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
    .shake {
        animation: shake 0.6s ease-in-out;
    }
`;
document.head.appendChild(style);

// Fonction pour l'animation de chargement du bouton Valider
function showValidateLoading(form) {
    const submitBtn = form.querySelector('.validate-btn');
    const icon = submitBtn.querySelector('i');
    const originalText = submitBtn.innerHTML;

    // Changer l'apparence du bouton
    submitBtn.disabled = true;
    submitBtn.style.opacity = '0.8';
    submitBtn.style.cursor = 'not-allowed';

    // Remplacer l'icône par un spinner
    icon.className = 'fas fa-spinner fa-spin';
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>Validation...';

    // Optionnel: restaurer l'état original si la soumission échoue
    setTimeout(() => {
        if (submitBtn.disabled) {
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
            submitBtn.style.cursor = 'pointer';
            submitBtn.innerHTML = originalText;
        }
    }, 10000); // 10 secondes de timeout
}

// Fonctions pour le modal de description
function showDescriptionModal(title, description) {
    // Remplir les informations du modal
    document.getElementById('descriptionModalTitle').textContent = title;
    document.getElementById('descriptionModalContent').textContent = description;
    document.getElementById('descriptionModalSubtitle').textContent = 'Voici la description complète de la demande "' + title + '"';
    
    // Afficher le modal avec animation
    const modal = document.getElementById('descriptionModal');
    modal.style.display = 'flex';
    
    // Forcer le reflow pour l'animation
    modal.offsetHeight;
    
    // Ajouter la classe show pour l'animation
    modal.classList.add('show');
    
    // Empêcher le scroll du body
    document.body.style.overflow = 'hidden';
}

function closeDescriptionModal() {
    const modal = document.getElementById('descriptionModal');
    
    // Retirer la classe show pour l'animation de fermeture
    modal.classList.remove('show');
    
    // Cacher le modal après l'animation
    setTimeout(() => {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }, 400);
}

// Fermer le modal de description en cliquant sur l'overlay
document.getElementById('descriptionModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDescriptionModal();
    }
});

// Fermer le modal de description avec la touche Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('descriptionModal').classList.contains('show')) {
        closeDescriptionModal();
    }
});
</script>
@endsection