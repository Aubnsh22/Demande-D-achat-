@extends('layouts.master_admin')

@section('title', 'Création d\'un compte')

@section('styles')
<style>
    body{

    }
    .signup-container {
        
        min-height: 100vh;
background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgb(255, 0, 0)"/></pattern></defs><rect width="200" height="200" fill="url(%23dots)"/></svg>');
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 2rem;
        position: relative;
        overflow: hidden;
        height: 100vh;
    }

    .signup-container::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: 
            radial-gradient(circle at 30% 30%, rgba(102, 126, 234, 0.1) 0%, transparent 20%),
            radial-gradient(circle at 70% 70%, rgba(118, 75, 162, 0.1) 0%, transparent 20%);
        animation: grain 8s steps(10) infinite;
        z-index: 1;
    }

    .form-card {
        margin-top: 100px;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        box-shadow:
            0 32px 64px rgba(0, 0, 0, 0.1),
            0 16px 32px rgba(0, 0, 0, 0.05),
            inset 0 1px 0 rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.3);
        width: 100%;
        max-width: 520px;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        position: relative;
        z-index: 2;
        overflow: hidden;
        transform: translateY(20px);
        opacity: 0;
        animation: slideIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #ea6666, #ff3535, #e20000);
        background-size: 200% 100%;
        animation: shimmer 3s linear infinite;
    }

    .form-header {
        padding: 2rem 2rem 1.5rem;
        text-align: center;
        flex-shrink: 0;
    }

    .form-header-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #ff0000, #ff5b5b);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        box-shadow: 0 12px 24px rgba(102, 126, 234, 0.3);
        animation: float 6s ease-in-out infinite;
    }

    .form-header-icon i {
        font-size: 2.5rem;
        color: white;
    }

    .form-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1.8rem;
        background: linear-gradient(135deg, #ff0000, #a11a09);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }

    .form-subtitle {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 1rem;
        font-weight: 400;
    }

    .form-body {
        padding: 0 2rem;
        flex-grow: 1;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: #ff0000 rgba(102, 126, 234, 0.1);
    }

    /* Custom scrollbar for Webkit browsers */
    .form-body::-webkit-scrollbar {
        width: 6px;
    }

    .form-body::-webkit-scrollbar-track {
        background: rgba(255, 0, 0, 0.1);
        border-radius: 10px;
    }

    .form-body::-webkit-scrollbar-thumb {
        background-color: #811a1a;
        border-radius: 10px;
        transition: background-color 0.3s;
    }

    .form-body::-webkit-scrollbar-thumb:hover {
        background-color: #810000;
    }

    .form-group {
        margin-bottom: 1.5rem;
        position: relative;
    }

    .form-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.95rem;
        color: #2c3e50;
        margin-bottom: 0.75rem;
        display: block;
        position: relative;
    }

    .form-label::after {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 0;
        width: 30px;
        height: 3px;
        background: linear-gradient(90deg, #ea6666, #a25f4b);
        border-radius: 3px;
        transition: width 0.3s ease;
    }

    .form-group:focus-within .form-label::after {
        width: 100%;
    }

    .form-control {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-family: 'Inter', sans-serif;
        font-size: 1rem;
        color: #2c3e50;
        background: rgba(255, 255, 255, 0.8);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .form-control:focus {
        outline: none;
        border-color: #c90000;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        background: rgba(255, 255, 255, 0.95);
    }

    .form-control::placeholder {
        color: #adb5bd;
        font-weight: 400;
    }

    .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236c757d' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px 12px;
    }

    .form-footer {
        padding: 1.5rem 2rem 2rem;
        flex-shrink: 0;
        background: linear-gradient(to top, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.95));
        border-top: 1px solid rgba(0, 0, 0, 0.05);
        position: relative;
        z-index: 1;
    }

    .submit-btn {
        width: 100%;
        padding: 1.25rem;
        background: linear-gradient(135deg, #b43d3d, #ff2020);
        border: none;
        border-radius: 12px;
        color: white;
        font-family: 'Poppins', sans-serif;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(255, 0, 0, 0.3);
    }

    .submit-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 0, 0, 0.2), transparent);
        transition: left 0.7s;
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 32px rgba(234, 102, 102, 0.4);
    }

    .submit-btn:hover::before {
        left: 100%;
    }

    .submit-btn:active {
        transform: translateY(-1px);
    }

    .submit-btn i {
        margin-right: 0.5rem;
    }

    /* Animations */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0) rotate(0deg);
        }
        50% {
            transform: translateY(-10px) rotate(5deg);
        }
    }

    @keyframes shimmer {
        0% {
            background-position: 0% 50%;
        }
        100% {
            background-position: 100% 50%;
        }
    }

    @keyframes grain {
        0%, 100% {
            transform: translate(0, 0);
        }
        10% {
            transform: translate(-5%, -10%);
        }
        20% {
            transform: translate(-15%, 5%);
        }
        30% {
            transform: translate(7%, -25%);
        }
        40% {
            transform: translate(-5%, 25%);
        }
        50% {
            transform: translate(-15%, 10%);
        }
        60% {
            transform: translate(15%, 0%);
        }
        70% {
            transform: translate(0%, 15%);
        }
        80% {
            transform: translate(3%, -35%);
        }
        90% {
            transform: translate(-10%, 10%);
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .signup-container {
            padding: 1rem;
        }

        .form-header {
            padding: 1.5rem 1.5rem 1rem;
        }

        .form-body {
            padding: 0 1.5rem;
        }

        .form-footer {
            padding: 1.5rem;
        }

        .form-header-icon {
            width: 70px;
            height: 70px;
        }

        .form-title {
            font-size: 1.6rem;
        }
    }

    @media (max-height: 700px) {
        .form-card {
            max-height: 80vh;
        }
    }

    /* Error and Success Messages */
    .modern-error-box, .modern-success-box {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid #ff0000;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        animation: slideIn 0.3s ease-out;
        position: relative;
        overflow: hidden;
    }

    .modern-success-box {
        border-left: 4px solid #28a745;
    }

    .modern-error-box::before, .modern-success-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, #ff0000, #ff6b6b);
    }

    .modern-success-box::before {
        background: linear-gradient(90deg, #28a745, #71dd8a);
    }

    .error-header, .success-header {
        display: flex;
        align-items: center;
        margin-bottom: 0.75rem;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
    }

    .success-header {
        color: #155724;
    }

    .error-icon, .success-icon {
        font-size: 1.2rem;
        margin-right: 0.75rem;
        animation: pulse 2s infinite;
    }

    .error-icon {
        color: #ff0000;
    }

    .success-icon {
        color: #28a745;
    }

    .error-list {
        padding-left: 1.5rem;
        margin: 0;
    }

    .error-list li, .modern-error-box p, .modern-success-box p {
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        color: #495057;
        margin-bottom: 0.25rem;
    }

    .modern-success-box p {
        color: #155724;
        margin-bottom: 0;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.1);
        }
        100% {
            transform: scale(1);
        }
    }

    /* Responsive adjustments for error messages */
    @media (max-width: 768px) {
        .modern-error-box, .modern-success-box {
            padding: 0.75rem;
        }

        .error-list li, .modern-error-box p, .modern-success-box p {
            font-size: 0.9rem;
        }
    }
</style>
@endsection

@section('content')
<div class="signup-container">
    <div class="form-card">
        <div class="form-header">
            <div class="form-header-icon">
                <i class="bi bi-person-plus"></i>
            </div>
            <h1 class="form-title">Créer un compte</h1>
            <p class="form-subtitle">Remplissez les informations ci-dessous</p>
        </div>

        <div class="form-body">
            <!-- Error Messages Section -->
            @if ($errors->any())
                <div class="alert alert-danger modern-error-box">
                    <div class="error-header">
                        <i class="bi bi-exclamation-circle-fill error-icon"></i>
                        <strong>Erreur de validation</strong>
                    </div>
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger modern-error-box">
                    <div class="error-header">
                        <i class="bi bi-exclamation-triangle-fill error-icon"></i>
                        <strong>Erreur</strong>
                    </div>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success modern-success-box">
                    <div class="success-header">
                        <i class="bi bi-check-circle-fill success-icon"></i>
                        <strong>Succès</strong>
                    </div>
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            <!-- End Error Messages Section -->

            <form action="{{ route('SignUp1') }}" method="POST" autocomplete="off">
                @csrf
                <div class="form-group">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom') }}" placeholder="Votre nom" required>
                </div>

                <div class="form-group">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" name="prenom" id="prenom" class="form-control" value="{{ old('prenom') }}" placeholder="Votre prénom" required>
                </div>

                <div class="form-group">
                    <label for="telephone" class="form-label">Téléphone</label>
                    <input type="text" name="telephone" id="telephone" class="form-control" value="{{ old('telephone') }}" placeholder="Numéro de téléphone" required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Adresse Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="email@exemple.com" required>
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Créez un mot de passe" required>
                </div>

                <div class="form-group">
                    <label for="adresse" class="form-label">Adresse</label>
                    <input type="text" name="adresse" id="adresse" class="form-control" value="{{ old('adresse') }}" placeholder="Votre adresse complète" required>
                </div>

                <div class="form-group">
                    <label for="role_id" class="form-label">Rôle</label>
                    <select id="role_id" name="role_id" class="form-control form-select" required>
                        <option value="" disabled {{ old('role_id') ? '' : 'selected' }}>Sélectionner un rôle</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" id="departement_field" style="display: none;">
                    <label for="departement_id" class="form-label">Département</label>
                    <select name="departement_id" id="departement_id" class="form-control form-select">
                        <option value="" disabled {{ old('departement_id') ? '' : 'selected' }}>Sélectionner un département</option>
                        @foreach ($departements as $departement)
                            <option value="{{ $departement->id }}" {{ old('departement_id') == $departement->id ? 'selected' : '' }}>
                                {{ $departement->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
            <button class="submit-btn" type="submit">
                <i class="bi bi-person-plus"></i> Créer le compte
            </button>
        
            </form>
        </div>

        
    </div>
</div>

{{-- Bootstrap Icons CDN --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script>
    // Affiche le champ département uniquement pour les rôles qui le nécessitent
    const roleSelect = document.getElementById('role_id');
    const departementField = document.getElementById('departement_field');
    const departementSelect = document.getElementById('departement_id');
    
    // Liste des rôles qui nécessitent un département
    const rolesWithDepartement = [
        @foreach($roles as $role)
            @if(in_array(strtolower($role->name), ['employee', 'employé', 'responsable_departement', 'responsable departement']))
                {{ $role->id }},
            @endif
        @endforeach
    ];

    function toggleDepartement() {
        if (roleSelect.value && rolesWithDepartement.includes(parseInt(roleSelect.value))) {
            departementField.style.display = 'block';
            departementSelect.required = true;
        } else {
            departementField.style.display = 'none';
            departementSelect.required = false;
            departementSelect.value = '';
        }
    }
    
    roleSelect.addEventListener('change', toggleDepartement);
    window.addEventListener('DOMContentLoaded', toggleDepartement);

    // Animation du formulaire
    document.addEventListener('DOMContentLoaded', function() {
        const formCard = document.querySelector('.form-card');
        formCard.style.opacity = '1';
        formCard.style.transform = 'translateY(0)';
    });
</script>
@endsection