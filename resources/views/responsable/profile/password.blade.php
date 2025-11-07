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
        animation: iconPulse 2s ease-in-out infinite;
    }

    .icon-wrapper i {
        font-size: 1.5rem;
        color: white;
    }

    .security-tips {
        background: linear-gradient(135deg, rgba(52, 152, 219, 0.1), rgba(41, 128, 185, 0.1));
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        border-left: 4px solid #3498db;
        position: relative;
        overflow: hidden;
        animation: slideInUp 0.6s ease-out 0.2s both;
    }

    .security-tips::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, rgba(52, 152, 219, 0.1), transparent);
        border-radius: 50%;
        transform: translate(30px, -30px);
    }

    .security-tips h6 {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1rem;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
    }

    .security-tips h6 i {
        margin-right: 0.5rem;
        color: #3498db;
        font-size: 1.2rem;
    }

    .security-tips ul {
        margin: 0;
        padding-left: 1.5rem;
        font-family: 'Inter', sans-serif;
        color: #5a6c7d;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .security-tips li {
        margin-bottom: 0.5rem;
        position: relative;
    }

    .security-tips li::marker {
        color: #3498db;
    }

    .form-group {
        margin-bottom: 1.5rem;
        position: relative;
        animation: slideInUp 0.6s ease-out forwards;
        opacity: 0;
    }

    .form-group:nth-child(1) { animation-delay: 0.3s; }
    .form-group:nth-child(2) { animation-delay: 0.4s; }
    .form-group:nth-child(3) { animation-delay: 0.5s; }

    .form-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.95rem;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        letter-spacing: -0.01em;
    }

    .form-label i {
        color: #ff9d00;
        margin-right: 0.5rem;
        width: 16px;
    }

    .password-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .password-icon {
        position: absolute;
        left: 1rem;
        color: #6c757d;
        font-size: 1rem;
        z-index: 2;
        transition: color 0.3s ease;
    }

    .form-control-modern {
        width: 100%;
        padding: 1rem 3rem 1rem 2.5rem;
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

    .form-control-modern:focus + .password-icon {
        color: #ff9d00;
    }

    .form-control-modern::placeholder {
        color: #adb5bd;
        font-weight: 400;
    }

    .toggle-password {
        position: absolute;
        right: 1rem;
        color: #6c757d;
        cursor: pointer;
        font-size: 1rem;
        transition: all 0.3s ease;
        z-index: 2;
        padding: 0.5rem;
        border-radius: 8px;
    }

    .toggle-password:hover {
        color: #ff9d00;
        background: rgba(255, 157, 0, 0.1);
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

    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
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
        .password-title {
            font-size: 2rem;
        }

        .security-tips {
            padding: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
                    <div class="password-header">
                        <div class="icon-wrapper">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h1 class="password-title">Changer Mot de Passe</h1>
                        <p class="password-subtitle">Sécurisez votre compte avec un nouveau mot de passe</p>
                    </div>

                    <div class="security-tips">
                        <h6><i class="fas fa-shield-alt"></i>Conseils de sécurité</h6>
                        <ul>
                            <li>Utilisez au moins 8 caractères</li>
                            <li>Mélangez majuscules, minuscules, chiffres et symboles</li>
                            <li>Évitez les mots du dictionnaire</li>
                            <li>N'utilisez pas d'informations personnelles</li>
                        </ul>
                    </div>

                    <form action="{{ route('responsable.profile.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="current_password" class="form-label">
                                <i class="fas fa-lock"></i>Mot de passe actuel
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
                                <i class="fas fa-key"></i>Nouveau mot de passe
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
                                <i class="fas fa-check-double"></i>Confirmer le nouveau mot de passe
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

                        <a href="{{ route('responsable.profile') }}" class="cancel-btn">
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
