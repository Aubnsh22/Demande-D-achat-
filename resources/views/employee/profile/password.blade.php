@extends('layouts.master_profile')

@section('title', 'Changer Mot de Passe - ProcureFlowr')

@section('styles')
<style>

    .password-card::before {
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

    .password-header {
        text-align: center;
        margin-bottom: 2rem;
        position: relative;
    }

    .password-title {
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

    .password-subtitle {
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
        padding: 1rem 1.25rem 1rem 2.5rem;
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

    .password-input-wrapper {
        position: relative;
    }

    .password-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        font-size: 1rem;
    }

    .toggle-password {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        cursor: pointer;
        font-size: 1rem;
        transition: color 0.3s ease;
    }

    .toggle-password:hover {
        color: #ff9d00;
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

    .security-tips {
        background: rgba(39, 174, 96, 0.1);
        border: 1px solid rgba(39, 174, 96, 0.2);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .security-tips h4 {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #27ae60;
        font-size: 1rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
    }

    .security-tips ul {
        font-family: 'Inter', sans-serif;
        color: #2c3e50;
        font-size: 0.9rem;
        margin: 0;
        padding-left: 1.5rem;
    }

    .security-tips li {
        margin-bottom: 0.5rem;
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
        .password-title {
            font-size: 2rem;
        }
        
        .password-card {
            margin: 1rem;
            border-radius: 20px;
        }
        
        .form-control-modern {
            padding: 0.875rem 1rem 0.875rem 2.25rem;
        }
    }
</style>
@endsection

@section('content')
<div>
                    <div class="password-header">
                        <div class="icon-wrapper">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h1 class="password-title">Changer Mot de Passe</h1>
                        <p class="password-subtitle">Mettez à jour votre mot de passe pour sécuriser votre compte</p>
                    </div>

                    <div class="security-tips">
                        <h4>
                            <i class="fas fa-shield-alt me-2"></i>
                            Conseils de sécurité
                        </h4>
                        <ul>
                            <li>Utilisez au moins 8 caractères</li>
                            <li>Mélangez majuscules, minuscules, chiffres et symboles</li>
                            <li>Évitez les mots du dictionnaire</li>
                            <li>N'utilisez pas d'informations personnelles</li>
                        </ul>
                    </div>

                    <form action="{{ route('employee.profile.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label for="current_password" class="form-label">
                                <i class="fas fa-key me-2"></i>Mot de passe actuel
                            </label>
                            <div class="password-input-wrapper">
                                <i class="fas fa-lock password-icon"></i>
                                <input 
                                    type="password" 
                                    name="current_password" 
                                    id="current_password" 
                                    class="form-control-modern" 
                                    placeholder="Votre mot de passe actuel"
                                    required
                                >
                                <i class="fas fa-eye toggle-password" onclick="togglePassword('current_password')"></i>
                            </div>
                            @error('current_password')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2"></i>Nouveau mot de passe
                            </label>
                            <div class="password-input-wrapper">
                                <i class="fas fa-key password-icon"></i>
                                <input 
                                    type="password" 
                                    name="password" 
                                    id="password" 
                                    class="form-control-modern" 
                                    placeholder="Votre nouveau mot de passe"
                                    required
                                >
                                <i class="fas fa-eye toggle-password" onclick="togglePassword('password')"></i>
                            </div>
                            @error('password')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">
                                <i class="fas fa-check-double me-2"></i>Confirmer le nouveau mot de passe
                            </label>
                            <div class="password-input-wrapper">
                                <i class="fas fa-key password-icon"></i>
                                <input 
                                    type="password" 
                                    name="password_confirmation" 
                                    id="password_confirmation" 
                                    class="form-control-modern" 
                                    placeholder="Confirmez votre nouveau mot de passe"
                                    required
                                >
                                <i class="fas fa-eye toggle-password" onclick="togglePassword('password_confirmation')"></i>
                            </div>
                        </div>

                        <button type="submit" class="submit-btn">
                            <i class="fas fa-save me-2"></i>
                            Mettre à jour le mot de passe
                        </button>
                        
                        <a href="{{ route('employee.profile') }}" class="cancel-btn">
                            <i class="fas fa-times me-2"></i>
                            Annuler
                        </a>
                    </form>
@endsection

@section('scripts')
<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = field.nextElementSibling;
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endsection
