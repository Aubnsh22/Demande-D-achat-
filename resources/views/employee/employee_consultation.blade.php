@extends('layouts.master_employee')

@section('title', 'Consulter Vos Demandes - ProcureFlowr')

@section('styles')
<style>
    body {
        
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
        opacity: 0.4;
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
        color: rgba(255, 255, 255, 0.9);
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
            0 32px 64px rgba(0, 0, 0, 0.15),
            0 16px 32px rgba(0, 0, 0, 0.1);
    }

    .request-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .request-id {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 0.9rem;
        color: #6c757d;
        background: rgba(108, 117, 125, 0.1);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        letter-spacing: 0.05em;
    }

    .request-date {
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        color: #6c757d;
        font-weight: 500;
    }

    .request-title {
        font-family: 'Poppins', sans-serif;
        font-size: 1.4rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1rem;
        letter-spacing: -0.01em;
        line-height: 1.3;
    }

    .status-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        letter-spacing: -0.01em;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .status-badge::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .status-badge:hover::before {
        left: 100%;
    }

    .status-pending {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
    }

    .status-approved {
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        color: white;
        box-shadow: 0 4px 8px rgba(46, 204, 113, 0.3);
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

    .modify-btn {
        background: linear-gradient(135deg, #ff9500, #e62222);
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
        box-shadow: 0 4px 8px rgba(243, 156, 18, 0.3);
    }

    .modify-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(243, 156, 18, 0.4);
    }

    .modification-section {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        width: 100%;
    }

    .modification-message {
        background: rgba(243, 156, 18, 0.1);
        border: 2px solid rgba(243, 156, 18, 0.2);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .message-header {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #f31212;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
    }

    .message-content {
        font-family: 'Inter', sans-serif;
        color: #2c3e50;
        font-size: 0.95rem;
        line-height: 1.5;
        background: rgba(255, 255, 255, 0.8);
        padding: 0.75rem;
        border-radius: 8px;
        border-left: 4px solid #f31212;
    }

    .cancel-btn {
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
    }

    .cancel-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(231, 76, 60, 0.4);
        color: white;
    }

    .cancel-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .cancel-btn:hover::before {
        left: 100%;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
        justify-content: flex-start;
    }

    .confirmation-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(8px);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
    }

    .confirmation-content {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        padding: 2.5rem;
        max-width: 450px;
        width: 90%;
        text-align: center;
        box-shadow:
            0 32px 64px rgba(0, 0, 0, 0.15),
            0 16px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        animation: modalSlideIn 0.3s ease-out;
    }

    .confirmation-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        box-shadow: 0 8px 16px rgba(231, 76, 60, 0.3);
    }

    .confirmation-icon i {
        font-size: 2rem;
        color: white;
    }

    .confirmation-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1rem;
    }

    .confirmation-message {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 1rem;
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    .confirmation-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-confirm-cancel {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 8px rgba(231, 76, 60, 0.3);
    }

    .btn-confirm-cancel:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(231, 76, 60, 0.4);
    }

    .btn-cancel-modal {
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        border: 2px solid rgba(108, 117, 125, 0.2);
        padding: 1rem 2rem;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-cancel-modal:hover {
        background: rgba(108, 117, 125, 0.2);
        color: #2c3e50;
        transform: translateY(-2px);
    }

    .progress-container {
        background: rgba(255, 255, 255, 0.8);
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 1rem;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .modern-progress {
        height: 12px;
        background: rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        overflow: hidden;
        position: relative;
        margin-bottom: 1rem;
    }

    .modern-progress-bar {
        height: 100%;
        border-radius: 10px;
        position: relative;
        transition: width 1s cubic-bezier(0.4, 0, 0.2, 1);
        animation: progressGlow 2s ease-in-out infinite alternate;
    }

    .progress-text {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.9rem;
        text-align: center;
        margin-bottom: 0.5rem;
    }

    .progress-details {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        color: #6c757d;
        text-align: center;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        position: relative;
        z-index: 2;
    }

    .empty-icon {
        font-size: 4rem;
        color: rgba(255, 255, 255, 0.6);
        margin-bottom: 1.5rem;
    }

    .empty-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        color: white;
        margin-bottom: 1rem;
    }

    .empty-subtitle {
        font-family: 'Inter', sans-serif;
        color: rgba(255, 255, 255, 0.8);
        font-size: 1.1rem;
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

    @keyframes progressGlow {
        0% { box-shadow: 0 0 5px rgba(255, 157, 0, 0.5); }
        100% { box-shadow: 0 0 20px rgba(255, 157, 0, 0.8), 0 0 30px rgba(255, 157, 0, 0.4); }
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
        }

        .status-container {
            flex-direction: column;
            align-items: stretch;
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
        background: linear-gradient(90deg, #ff9d00, #ff6b35);
        border-radius: 20px 20px 0 0;
    }

    .search-form {
        display: grid;
        grid-template-columns: 1fr auto auto auto;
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
        border-color: #ff9d00;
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
        box-shadow: 0 4px 8px rgba(255, 0, 0, 0.3);
    }

    .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(255, 0, 0, 0.4);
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

    /* Modal de Modification Styles */
    .modify-modal-overlay {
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

    .modify-modal-overlay.show {
        display: flex;
        opacity: 1;
    }

    .modify-modal-content {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border-radius: 24px;
        padding: 2.5rem;
        max-width: 600px;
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

    .modify-modal-overlay.show .modify-modal-content {
        transform: scale(1) translateY(0);
    }

    .modify-modal-content::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #f39c12, #e67e22);
        border-radius: 24px 24px 0 0;
    }

    .modify-modal-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .modify-modal-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #f39c12, #e67e22);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        box-shadow: 0 12px 24px rgba(243, 156, 18, 0.3);
        animation: modifyIconPulse 2s ease-in-out infinite;
    }

    .modify-modal-icon i {
        font-size: 2.2rem;
        color: white;
    }

    @keyframes modifyIconPulse {
        0%, 100% {
            box-shadow: 0 12px 24px rgba(243, 156, 18, 0.3);
            transform: scale(1);
        }
        50% {
            box-shadow: 0 16px 32px rgba(243, 156, 18, 0.5);
            transform: scale(1.05);
        }
    }

    .modify-modal-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }

    .modify-modal-subtitle {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 1rem;
        margin-bottom: 0;
        line-height: 1.5;
    }

    .modify-form-group {
        margin-bottom: 1.5rem;
    }

    .modify-form-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.95rem;
        margin-bottom: 0.75rem;
        display: block;
    }

    .modify-form-input, .modify-form-textarea {
        width: 100%;
        padding: 1rem;
        border: 2px solid #e9ecef;
        border-radius: 16px;
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        color: #2c3e50;
        background: rgba(255, 255, 255, 0.8);
        transition: all 0.3s ease;
        line-height: 1.6;
    }

    .modify-form-textarea {
        min-height: 120px;
        resize: vertical;
    }

    .modify-form-input:focus, .modify-form-textarea:focus {
        outline: none;
        border-color: #f39c12;
        box-shadow: 0 0 0 4px rgba(243, 156, 18, 0.1);
        background: rgba(255, 255, 255, 0.95);
    }

    .modify-form-input::placeholder, .modify-form-textarea::placeholder {
        color: #adb5bd;
        font-style: italic;
    }

    .modify-modal-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 2rem;
    }

    .btn-modify-submit {
        background: linear-gradient(135deg, #f39c12, #e67e22);
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 16px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 6px 12px rgba(243, 156, 18, 0.3);
        position: relative;
        overflow: hidden;
        min-width: 140px;
    }

    .btn-modify-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(243, 156, 18, 0.4);
    }

    .btn-modify-cancel {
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

    .btn-modify-cancel:hover {
        background: rgba(108, 117, 125, 0.2);
        color: #2c3e50;
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(108, 117, 125, 0.2);
    }

    .responsable-message-display {
        background: rgba(243, 156, 18, 0.1);
        border: 2px solid rgba(243, 156, 18, 0.2);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }

    .responsable-message-header {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #f39c12;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
    }

    .responsable-message-content {
        font-family: 'Inter', sans-serif;
        color: #2c3e50;
        font-size: 0.95rem;
        line-height: 1.5;
        background: rgba(255, 255, 255, 0.8);
        padding: 0.75rem;
        border-radius: 8px;
        border-left: 4px solid #f39c12;
    }

    /* Modal de Description Styles */
    .description-modal-overlay {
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

    .description-modal-overlay.show {
        display: flex;
        opacity: 1;
    }

    .description-modal-content {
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

    .description-modal-overlay.show .description-modal-content {
        transform: scale(1) translateY(0);
    }

    .description-modal-content::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ff9d00, #ff6b35);
        border-radius: 24px 24px 0 0;
    }

    .description-modal-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .description-modal-icon {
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

    .description-modal-icon i {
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

    .description-modal-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }

    .description-modal-subtitle {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 1rem;
        margin-bottom: 0;
        line-height: 1.5;
    }

    .description-form-group {
        margin-bottom: 1.5rem;
    }

    .description-form-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.95rem;
        margin-bottom: 0.75rem;
        display: block;
    }

    .description-form-textarea {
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

    .description-form-textarea:focus {
        outline: none;
        border-color: #ff9d00;
        box-shadow: 0 0 0 4px rgba(255, 157, 0, 0.1);
        background: rgba(255, 255, 255, 0.95);
    }

    .description-form-textarea::placeholder {
        color: #adb5bd;
        font-style: italic;
    }

    .description-modal-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-description-cancel {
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

    .btn-description-cancel:hover {
        background: rgba(108, 117, 125, 0.2);
        color: #2c3e50;
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(108, 117, 125, 0.2);
    }

    .view-details-btn {
        background: linear-gradient(135deg, #3498db, #2980b9);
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
        box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
    }

    .view-details-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(52, 152, 219, 0.4);
    }

    /* Responsive Modal */
    @media (max-width: 768px) {
        .description-modal-content {
            padding: 2rem;
            margin: 1rem;
            max-width: none;
            width: calc(100% - 2rem);
        }

        .description-modal-title {
            font-size: 1.6rem;
        }

        .description-modal-actions {
            flex-direction: column;
        }

        .btn-description-cancel {
            width: 100%;
        }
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
            <h1 class="page-title">Vos Demandes d'Achat</h1>
            <p class="page-subtitle">Suivez l'état de vos demandes en temps réel</p>
        </div>

        <!-- Barre de recherche et filtres -->
        <div class="search-filter-container">
            <form method="GET" action="{{ route('employee_consultation') }}" class="search-form">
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
                            placeholder="Rechercher par titre ou description..."
                            value="{{ request('search') }}"
                        >
                    </div>
                </div>

                <div>
                    <label for="status" class="search-label">
                        <i class="fas fa-filter me-1"></i>Statut
                    </label>
                    <select name="status" id="status" class="filter-select">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Tous les statuts</option>
                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>En attente</option>
                        <option value="2" {{ request('status') == '2' ? 'selected' : '' }}>Accepté par responsable</option>
                        <option value="3" {{ request('status') == '3' ? 'selected' : '' }}>Lancé par service d'achat</option>
                        <option value="4" {{ request('status') == '4' ? 'selected' : '' }}>Accepté par directeur</option>
                        <option value="5" {{ request('status') == '5' ? 'selected' : '' }}>Réceptionné</option>
                        <option value="6" {{ request('status') == '6' ? 'selected' : '' }}>Clôturé</option>
                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>À modifier</option>
                        <option value="-1" {{ request('status') == '-1' ? 'selected' : '' }}>Refusé</option>
                    </select>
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
                    <a href="{{ route('employee_consultation') }}" class="reset-btn">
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
                @if(request('status') && request('status') !== 'all')
                    @php
                        $statusLabels = [
                            '1' => 'En attente',
                            '2' => 'Accepté par responsable',
                            '3' => 'Lancé par service d\'achat',
                            '4' => 'Accepté par directeur',
                            '5' => 'Réceptionné',
                            '6' => 'Clôturé',
                            '0' => 'À modifier',
                            '-1' => 'Refusé'
                        ];
                    @endphp
                    avec le statut "<strong>{{ $statusLabels[request('status')] ?? 'Inconnu' }}</strong>"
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
            @forelse($demandes as $demande)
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

                    <div class="status-container">
                        @if($demande->statut == 1)
                            <div class="action-buttons">
                                <span class="status-badge status-pending">
                                    <i class="fas fa-clock me-2"></i>En attente
                                </span>
                                <button class="view-details-btn" onclick="showDescriptionModal({{ json_encode($demande->titre) }}, {{ json_encode($demande->description_besoins) }})">
                                    <i class="fas fa-plus-circle me-1"></i>Voir plus
                                </button>
                                <button class="cancel-btn" onclick="showCancelModal({{ $demande->id }}, '{{ $demande->titre }}')">
                                    <i class="fas fa-trash me-2"></i>Annuler
                                </button>
                                <button type="button" class="modify-btn" onclick="showModifyModal({{ $demande->id }}, '{{ $demande->titre }}', '{{ addslashes($demande->description_besoins) }}', '{{ addslashes($demande->message ?? '') }}')">
                                    <i class="fas fa-edit me-2"></i>Modifier
                                </button>
                            </div>
                        @elseif($demande->statut == 2)
                            <div class="action-buttons">
                                <span class="status-badge status-approved">
                                    <i class="fas fa-check-circle me-2"></i>Accepté par responsable
                                </span>
                                <button class="view-details-btn" onclick="showDescriptionModal({{ json_encode($demande->titre) }}, {{ json_encode($demande->description_besoins) }})">
                                    <i class="fas fa-plus-circle me-1"></i>Voir plus
                                </button>
                            </div>
                        @elseif($demande->statut == 3)
                            <div class="action-buttons">
                                <span class="status-badge status-launched">
                                    <i class="fas fa-rocket me-2"></i>Lancée par service d'achat
                                </span>
                                <button class="view-details-btn" onclick="showDescriptionModal({{ json_encode($demande->titre) }}, {{ json_encode($demande->description_besoins) }})">
                                    <i class="fas fa-plus-circle me-1"></i>Voir plus
                                </button>
                            </div>
                        @elseif($demande->statut == 0)
                            <div class="modification-section">
                                @if($demande->message)
                                    <div class="modification-message">
                                        <div class="message-header">
                                            <i class="fas fa-comment-alt me-2"></i>
                                            <strong>Message du responsable :</strong>
                                        </div>
                                        <div class="message-content">{{ $demande->message }}</div>
                                    </div>
                                @endif
                                <div class="action-buttons">
                                    <button class="view-details-btn" onclick="showDescriptionModal({{ json_encode($demande->titre) }}, {{ json_encode($demande->description_besoins) }})">
                                        <i class="fas fa-plus-circle me-1"></i>Voir plus
                                    </button>
                                    <button type="button" class="modify-btn" onclick="showModifyModal({{ $demande->id }}, '{{ $demande->titre }}', '{{ addslashes($demande->description_besoins) }}', '{{ addslashes($demande->message ?? '') }}')">
                                        <i class="fas fa-edit me-2"></i>Modifier la demande
                                    </button>
                                </div>
                            </div>
                        @elseif($demande->statut == -1)
                            <div class="action-buttons">
                                <span class="status-badge status-rejected">
                                    <i class="fas fa-times-circle me-2"></i>Refusé
                                </span>
                                <button class="view-details-btn" onclick="showDescriptionModal({{ json_encode($demande->titre) }}, {{ json_encode($demande->description_besoins) }})">
                                    <i class="fas fa-plus-circle me-1"></i>Voir plus
                                </button>
                            </div>
                        @elseif($demande->statut == 5)
                            @if($demande->Reception && $demande->DemandeServiceAchat)
                                @php
                                    $quantiteRecue = $demande->Reception->quantite_recue ?? 0;
                                    $quantiteTotale = $demande->DemandeServiceAchat->quantite ?? 1;
                                    $pourcentage = $quantiteTotale > 0 ? intval(($quantiteRecue * 100) / $quantiteTotale) : 0;
                                @endphp
                                <div class="action-buttons">
                                    @if($demande->Reception->recetion_finale == 1)
                                        <span class="status-badge status-received">
                                            <i class="fas fa-check-double me-2"></i>100% Reçu - En attente de clôture
                                        </span>
                                    @else
                                        <div class="progress-container">
                                            <div class="progress-text">Réception en cours</div>
                                            <div class="modern-progress">
                                                <div class="modern-progress-bar
                                                    @if($pourcentage == 0) bg-secondary
                                                    @elseif($pourcentage < 50) bg-danger
                                                    @elseif($pourcentage < 100) bg-warning
                                                    @else bg-success @endif"
                                                    style="width: {{ $pourcentage }}%">
                                                </div>
                                            </div>
                                            <div class="progress-details">
                                                <strong>{{ $pourcentage }}%</strong> - {{ $quantiteRecue }}/{{ $quantiteTotale }} reçu
                                            </div>
                                        </div>
                                    @endif
                                    <button class="view-details-btn" onclick="showDescriptionModal({{ json_encode($demande->titre) }}, {{ json_encode($demande->description_besoins) }})">
                                        <i class="fas fa-plus-circle me-1"></i>Voir plus
                                    </button>
                                </div>
                            @else
                                <div class="action-buttons">
                                    <span class="status-badge status-approved">
                                        <i class="fas fa-user-check me-2"></i>Accepté par le directeur
                                    </span>
                                    <button class="view-details-btn" onclick="showDescriptionModal({{ json_encode($demande->titre) }}, {{ json_encode($demande->description_besoins) }})">
                                        <i class="fas fa-plus-circle me-1"></i>Voir plus
                                    </button>
                                </div>
                            @endif
                        @elseif($demande->statut == 4)
                            <div class="action-buttons">
                                <span class="status-badge status-received">
                                    <i class="fas fa-box me-2"></i>Confirmé Par Directeur
                                </span>
                                <button class="view-details-btn" onclick="showDescriptionModal({{ json_encode($demande->titre) }}, {{ json_encode($demande->description_besoins) }})">
                                    <i class="fas fa-plus-circle me-1"></i>Voir plus
                                </button>
                            </div>
                        @elseif($demande->statut == 6)
                            <div class="action-buttons">
                                <span class="status-badge status-closed">
                                    <i class="fas fa-flag-checkered me-2"></i>Reception Totale
                                </span>
                                <button class="view-details-btn" onclick="showDescriptionModal({{ json_encode($demande->titre) }}, {{ json_encode($demande->description_besoins) }})">
                                    <i class="fas fa-plus-circle me-1"></i>Voir plus
                                </button>
                            </div>
                        @elseif($demande->statut == 7)
                            <div class="action-buttons">
                                <span class="status-badge status-received">
                                    <i class="fas fa-box me-2"></i>Cloturé
                                </span>
                                <button class="view-details-btn" onclick="showDescriptionModal({{ json_encode($demande->titre) }}, {{ json_encode($demande->description_besoins) }})">
                                    <i class="fas fa-plus-circle me-1"></i>Voir plus
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <h2 class="empty-title">Aucune demande trouvée</h2>
                    <p class="empty-subtitle">Vous n'avez pas encore effectué de demandes d'achat</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal de Description -->
<div class="description-modal-overlay" id="descriptionModal">
    <div class="description-modal-content">
        <div class="description-modal-header">
            <div class="description-modal-icon">
                <i class="fas fa-align-left"></i>
            </div>
            <h2 class="description-modal-title">Description détaillée</h2>
            <p class="description-modal-subtitle" id="descriptionModalSubtitle">Voici la description complète de la demande</p>
        </div>

        <div class="description-modal-body">
            <div class="description-form-group">
                <label class="description-form-label">
                    <i class="fas fa-tag me-2"></i>Titre de la demande
                </label>
                <div class="form-control" id="descriptionModalTitle" style="background: rgba(255, 255, 255, 0.8); border: 2px solid #e9ecef; border-radius: 12px; padding: 1rem; font-weight: 600;">
                    <!-- Titre sera inséré ici -->
                </div>
            </div>

            <div class="description-form-group">
                <label class="description-form-label">
                    <i class="fas fa-align-left me-2"></i>Description complète
                </label>
                <div class="description-form-textarea" id="descriptionModalContent" style="background: rgba(255, 255, 255, 0.8); border: 2px solid #e9ecef; border-radius: 12px; padding: 1rem; min-height: 200px; white-space: pre-wrap;">
                    <!-- Description sera insérée ici -->
                </div>
            </div>
        </div>

        <div class="description-modal-actions">
            <button type="button" class="btn-description-cancel" onclick="closeDescriptionModal()">
                <i class="fas fa-times me-2"></i>Fermer
            </button>
        </div>
    </div>
</div>

<!-- Modal de Modification -->
<div class="modify-modal-overlay" id="modifyModal">
    <div class="modify-modal-content">
        <div class="modify-modal-header">
            <div class="modify-modal-icon">
                <i class="fas fa-edit"></i>
            </div>
            <h2 class="modify-modal-title">Modifier la Demande</h2>
            <p class="modify-modal-subtitle">Apportez les modifications demandées par votre responsable</p>
        </div>

        <div class="modify-modal-body">
            <!-- Message du responsable -->
            <div id="responsableMessageDisplay" class="responsable-message-display" style="display: none;">
                <div class="responsable-message-header">
                    <i class="fas fa-comment-alt me-2"></i>
                    <strong>Message du responsable :</strong>
                </div>
                <div id="responsableMessageContent" class="responsable-message-content"></div>
            </div>

            <form id="modifyForm" action="{{ route('employer.modifier') }}" method="POST">
                @csrf
                <input type="hidden" name="id" id="modifyRequestId">

                <div class="modify-form-group">
                    <label for="modifyTitle" class="modify-form-label">
                        <i class="fas fa-tag me-2"></i>Titre de la demande
                    </label>
                    <input
                        type="text"
                        name="titre"
                        id="modifyTitle"
                        class="modify-form-input"
                        placeholder="Titre de votre demande d'achat..."
                        required
                        maxlength="255"
                    >
                </div>

                <div class="modify-form-group">
                    <label for="modifyDescription" class="modify-form-label">
                        <i class="fas fa-align-left me-2"></i>Description détaillée
                    </label>
                    <textarea
                        name="description"
                        id="modifyDescription"
                        class="modify-form-textarea"
                        placeholder="Décrivez précisément vos besoins, quantités, spécifications techniques..."
                        required
                        maxlength="1000"
                    ></textarea>
                </div>
            </form>
        </div>

        <div class="modify-modal-actions">
            <button type="button" class="btn-modify-cancel" onclick="closeModifyModal()">
                <i class="fas fa-times me-2"></i>Annuler
            </button>
            <button type="button" class="btn-modify-submit" onclick="submitModifyForm()">
                <i class="fas fa-paper-plane me-2"></i>Envoyer les Modifications
            </button>
        </div>
    </div>
</div>

<!-- Modal de Confirmation d'Annulation -->
<div class="confirmation-modal" id="cancelModal">
    <div class="confirmation-content">
        <div class="confirmation-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <h3 class="confirmation-title">Confirmer l'Annulation</h3>
        <p class="confirmation-message">
            Êtes-vous sûr de vouloir annuler la demande "<span id="demandeTitre"></span>" ?
            <br><br>
            <strong>Cette action est irréversible.</strong>
        </p>
        <div class="confirmation-buttons">
            <form id="cancelForm" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-confirm-cancel">
                    <i class="fas fa-trash me-2"></i>Oui, Annuler
                </button>
            </form>
            <button class="btn-cancel-modal" onclick="hideCancelModal()">
                <i class="fas fa-times me-2"></i>Non, Garder
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function showCancelModal(demandeId, demandeTitre) {
    const modal = document.getElementById('cancelModal');
    const form = document.getElementById('cancelForm');
    const titreSpan = document.getElementById('demandeTitre');

    // Mettre à jour le titre de la demande
    titreSpan.textContent = demandeTitre;

    // Mettre à jour l'action du formulaire
    form.action = `/demandes/annuler/${demandeId}`;

    // Afficher la modal
    modal.style.display = 'flex';

    // Ajouter l'animation d'entrée
    setTimeout(() => {
        modal.querySelector('.confirmation-content').style.animation = 'modalSlideIn 0.3s ease-out';
    }, 10);

    // Fermer avec Escape
    document.addEventListener('keydown', handleEscapeKey);
}

function hideCancelModal() {
    const modal = document.getElementById('cancelModal');
    const content = modal.querySelector('.confirmation-content');

    // Animation de sortie
    content.style.animation = 'modalSlideOut 0.3s ease-out';

    setTimeout(() => {
        modal.style.display = 'none';
        content.style.animation = '';
    }, 300);

    // Retirer l'event listener
    document.removeEventListener('keydown', handleEscapeKey);
}

function handleEscapeKey(e) {
    if (e.key === 'Escape') {
        hideCancelModal();
    }
}

// Fermer la modal en cliquant sur l'overlay
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('cancelModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                hideCancelModal();
            }
        });
    }
});

// Ajouter l'animation de sortie
const style = document.createElement('style');
style.textContent = `
    @keyframes modalSlideOut {
        from {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
        to {
            opacity: 0;
            transform: scale(0.8) translateY(-50px);
        }
    }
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

// Fonctions pour le modal de modification
let currentModifyId = null;

function showModifyModal(requestId, currentTitle, currentDescription, responsableMessage) {
    currentModifyId = requestId;

    // Remplir les informations du modal
    document.getElementById('modifyRequestId').value = requestId;
    document.getElementById('modifyTitle').value = currentTitle;
    document.getElementById('modifyDescription').value = currentDescription;

    // Afficher le message du responsable s'il existe
    const messageDisplay = document.getElementById('responsableMessageDisplay');
    if (responsableMessage && responsableMessage.trim() !== '') {
        messageDisplay.style.display = 'block';
        document.getElementById('responsableMessageContent').textContent = responsableMessage;
    } else {
        messageDisplay.style.display = 'none';
    }

    // Afficher le modal avec animation
    const modal = document.getElementById('modifyModal');
    modal.style.display = 'flex';

    // Forcer le reflow pour l'animation
    modal.offsetHeight;

    // Ajouter la classe show pour l'animation
    modal.classList.add('show');

    // Focus sur le titre
    setTimeout(() => {
        document.getElementById('modifyTitle').focus();
    }, 300);

    // Empêcher le scroll du body
    document.body.style.overflow = 'hidden';
}

function closeModifyModal() {
    const modal = document.getElementById('modifyModal');

    // Retirer la classe show pour l'animation de fermeture
    modal.classList.remove('show');

    // Cacher le modal après l'animation
    setTimeout(() => {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }, 400);
}

function submitModifyForm() {
    const title = document.getElementById('modifyTitle').value.trim();
    const description = document.getElementById('modifyDescription').value.trim();

    if (!title || !description) {
        // Animation de secousse pour indiquer l'erreur
        const inputs = [document.getElementById('modifyTitle'), document.getElementById('modifyDescription')];
        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.style.borderColor = '#e74c3c';
                input.classList.add('shake');

                setTimeout(() => {
                    input.classList.remove('shake');
                    input.style.borderColor = '#e9ecef';
                }, 600);
            }
        });

        return;
    }

    // Animation de chargement
    const submitBtn = document.querySelector('.btn-modify-submit');
    submitBtn.classList.add('btn-loading');
    submitBtn.disabled = true;

    // Soumettre le formulaire
    setTimeout(() => {
        document.getElementById('modifyForm').submit();
    }, 500);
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
document.addEventListener('DOMContentLoaded', function() {
    const descriptionModal = document.getElementById('descriptionModal');
    if (descriptionModal) {
        descriptionModal.addEventListener('click', function(e) {
            if (e.target === descriptionModal) {
                closeDescriptionModal();
            }
        });
    }

    const modifyModal = document.getElementById('modifyModal');
    if (modifyModal) {
        modifyModal.addEventListener('click', function(e) {
            if (e.target === modifyModal) {
                closeModifyModal();
            }
        });
    }
});

// Fermer les modals avec la touche Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        if (document.getElementById('descriptionModal').classList.contains('show')) {
            closeDescriptionModal();
        }
        if (document.getElementById('modifyModal').classList.contains('show')) {
            closeModifyModal();
        }
    }
});
</script>
@endsection