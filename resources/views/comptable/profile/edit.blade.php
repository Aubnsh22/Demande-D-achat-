@extends('layouts.master_profile')

@section('title', 'Modifier Profil - ProcureFlowr')

@section('styles')
<style>
    .form-header {
        text-align: center;
        margin-bottom: 2rem;
        position: relative;
    }

    .form-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #2c3e50, #34495e);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    .form-subtitle {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 1.1rem;
        font-weight: 400;
        letter-spacing: -0.01em;
    }

    .icon-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
        border-radius: 16px;
        margin: 0 auto 1.5rem;
        box-shadow: 0 8px 16px rgba(255, 157, 0, 0.3);
        animation: iconPulse 2s ease-in-out infinite;
    }

    .icon-wrapper i {
        font-size: 1.5rem;
        color: white;
    }

    .form-group {
        margin-bottom: 1.5rem;
        position: relative;
        animation: slideInUp 0.6s ease-out forwards;
        opacity: 0;
    }

    .form-group:nth-child(1) { animation-delay: 0.1s; }
    .form-group:nth-child(2) { animation-delay: 0.2s; }
    .form-group:nth-child(3) { animation-delay: 0.3s; }
    .form-group:nth-child(4) { animation-delay: 0.4s; }
    .form-group:nth-child(5) { animation-delay: 0.5s; }

    .form-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.95rem;
        margin-bottom: 0.75rem;
        display: block;
        letter-spacing: -0.01em;
        position: relative;
    }

    .form-label::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 30px;
        height: 2px;
        background: linear-gradient(90deg, #ff9d00, #ff6b35);
        border-radius: 1px;
    }

    .form-control-modern {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-family: 'Inter', sans-serif;
        font-size: 1rem;
        font-weight: 400;
        color: #2c3e50;
        background: rgba(255, 255, 255, 0.8);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        backdrop-filter: blur(10px);
        letter-spacing: -0.01em;
    }

    .form-control-modern:focus {
        outline: none;
        border-color: #ff9d00;
        box-shadow:
            0 0 0 4px rgba(255, 157, 0, 0.1),
            0 8px 16px rgba(255, 157, 0, 0.15);
        background: rgba(255, 255, 255, 0.95);
        transform: translateY(-2px);
    }

    .form-control-modern::placeholder {
        color: #adb5bd;
        font-weight: 400;
    }

    .textarea-modern {
        resize: vertical;
        min-height: 100px;
        font-family: 'Inter', sans-serif;
        line-height: 1.6;
    }

    .submit-btn {
        width: 100%;
        padding: 1.25rem 2rem;
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
        border: none;
        border-radius: 12px;
        color: white;
        font-family: 'Poppins', sans-serif;
        font-size: 1.1rem;
        font-weight: 600;
        letter-spacing: -0.01em;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 16px rgba(255, 157, 0, 0.3);
        margin-bottom: 1rem;
        animation: slideInUp 0.6s ease-out 0.6s both;
    }

    .submit-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(255, 157, 0, 0.4);
    }

    .submit-btn:hover::before {
        left: 100%;
    }

    .cancel-btn {
        width: 100%;
        padding: 1rem 2rem;
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        border: 2px solid rgba(108, 117, 125, 0.2);
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        animation: slideInUp 0.6s ease-out 0.7s both;
    }

    .cancel-btn:hover {
        background: rgba(108, 117, 125, 0.2);
        color: #2c3e50;
        transform: translateY(-2px);
    }

    @keyframes iconPulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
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

    @media (max-width: 768px) {
        .form-title {
            font-size: 2rem;
        }

        .form-control-modern {
            padding: 0.875rem 1rem;
        }
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ff9d00, #ff6b35, #ff9d00);
        background-size: 200% 100%;
        animation: shimmer 3s ease-in-out infinite;
    }

    .form-header {
        text-align: center;
        margin-bottom: 2rem;
        position: relative;
    }

    .form-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #2c3e50, #34495e);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    .form-subtitle {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 1.1rem;
        font-weight: 400;
        letter-spacing: -0.01em;
    }

    .icon-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
        border-radius: 16px;
        margin: 0 auto 1.5rem;
        box-shadow: 0 8px 16px rgba(255, 157, 0, 0.3);
    }

    .icon-wrapper i {
        font-size: 1.5rem;
        color: white;
    }

    .form-group {
        margin-bottom: 1.5rem;
        position: relative;
    }

    .form-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.95rem;
        margin-bottom: 0.75rem;
        display: block;
        letter-spacing: -0.01em;
        position: relative;
    }

    .form-label::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 30px;
        height: 2px;
        background: linear-gradient(90deg, #ff9d00, #ff6b35);
        border-radius: 1px;
    }

    .form-control-modern {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-family: 'Inter', sans-serif;
        font-size: 1rem;
        font-weight: 400;
        color: #2c3e50;
        background: rgba(255, 255, 255, 0.8);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        backdrop-filter: blur(10px);
        letter-spacing: -0.01em;
    }

    .form-control-modern:focus {
        outline: none;
        border-color: #ff9d00;
        box-shadow: 
            0 0 0 4px rgba(255, 157, 0, 0.1),
            0 8px 16px rgba(255, 157, 0, 0.15);
        background: rgba(255, 255, 255, 0.95);
        transform: translateY(-2px);
    }

    .form-control-modern::placeholder {
        color: #adb5bd;
        font-weight: 400;
    }

    .textarea-modern {
        resize: vertical;
        min-height: 100px;
        font-family: 'Inter', sans-serif;
        line-height: 1.6;
    }

    .submit-btn {
        width: 100%;
        padding: 1.25rem 2rem;
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
        border: none;
        border-radius: 12px;
        color: white;
        font-family: 'Poppins', sans-serif;
        font-size: 1.1rem;
        font-weight: 600;
        letter-spacing: -0.01em;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 16px rgba(255, 157, 0, 0.3);
        margin-bottom: 1rem;
    }

    .submit-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(255, 157, 0, 0.4);
    }

    .submit-btn:hover::before {
        left: 100%;
    }

    .cancel-btn {
        width: 100%;
        padding: 1rem 2rem;
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        border: 2px solid rgba(108, 117, 125, 0.2);
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .cancel-btn:hover {
        background: rgba(108, 117, 125, 0.2);
        color: #2c3e50;
        transform: translateY(-2px);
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
        .form-title {
            font-size: 2rem;
        }
        
        .form-card {
            margin: 1rem;
            border-radius: 20px;
        }
        
        .form-control-modern {
            padding: 0.875rem 1rem;
        }
    }
</style>
@endsection

@section('content')
<div>
                    <div class="form-header">
                        <div class="icon-wrapper">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <h1 class="form-title">Modifier Profil</h1>
                        <p class="form-subtitle">Mettez à jour vos informations personnelles</p>
                    </div>

                    <form action="{{ route('comptable.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label for="prenom" class="form-label">
                                <i class="fas fa-user me-2"></i>Prénom
                            </label>
                            <input 
                                type="text" 
                                name="prenom" 
                                id="prenom" 
                                class="form-control-modern" 
                                value="{{ old('prenom', $user->prenom) }}"
                                placeholder="Votre prénom"
                                required
                            >
                            @error('prenom')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="nom" class="form-label">
                                <i class="fas fa-user me-2"></i>Nom
                            </label>
                            <input 
                                type="text" 
                                name="nom" 
                                id="nom" 
                                class="form-control-modern" 
                                value="{{ old('nom', $user->nom) }}"
                                placeholder="Votre nom"
                                required
                            >
                            @error('nom')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-2"></i>Email
                            </label>
                            <input 
                                type="email" 
                                name="email" 
                                id="email" 
                                class="form-control-modern" 
                                value="{{ old('email', $user->email) }}"
                                placeholder="votre.email@exemple.com"
                                required
                            >
                            @error('email')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="telephone" class="form-label">
                                <i class="fas fa-phone me-2"></i>Téléphone
                            </label>
                            <input 
                                type="tel" 
                                name="telephone" 
                                id="telephone" 
                                class="form-control-modern" 
                                value="{{ old('telephone', $user->telephone) }}"
                                placeholder="Votre numéro de téléphone"
                            >
                            @error('telephone')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="adresse" class="form-label">
                                <i class="fas fa-map-marker-alt me-2"></i>Adresse
                            </label>
                            <textarea 
                                name="adresse" 
                                id="adresse" 
                                class="form-control-modern textarea-modern" 
                                placeholder="Votre adresse complète"
                            >{{ old('adresse', $user->adresse) }}</textarea>
                            @error('adresse')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="submit-btn">
                            <i class="fas fa-save me-2"></i>
                            Enregistrer les modifications
                        </button>
                        
                        <a href="{{ route('employee.profile') }}" class="cancel-btn">
                            <i class="fas fa-times me-2"></i>
                            Annuler
                        </a>
                    </form>
@endsection
