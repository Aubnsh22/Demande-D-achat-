@extends('layouts.master_profile')

@section('title', 'Mon Profil - ProcureFlowr')

@section('styles')
<style>
    .profile-header {
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
    }

    .profile-avatar-large {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #ff9d00;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 16px rgba(255, 157, 0, 0.3);
        animation: avatarFloat 3s ease-in-out infinite;
    }

    .profile-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #2c3e50, #34495e);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
    }

    .profile-subtitle {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 1.1rem;
        margin-bottom: 0;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .info-item {
        background: rgba(255, 255, 255, 0.8);
        border-radius: 15px;
        padding: 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
        animation: slideInUp 0.6s ease-out forwards;
        opacity: 0;
    }

    .info-item:nth-child(1) { animation-delay: 0.1s; }
    .info-item:nth-child(2) { animation-delay: 0.2s; }
    .info-item:nth-child(3) { animation-delay: 0.3s; }
    .info-item:nth-child(4) { animation-delay: 0.4s; }

    .info-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .info-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #ff9d00;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
    }

    .info-label i {
        margin-right: 0.5rem;
        width: 20px;
    }

    .info-value {
        font-family: 'Inter', sans-serif;
        color: #2c3e50;
        font-size: 1.1rem;
        font-weight: 500;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
        animation: slideInUp 0.6s ease-out 0.5s both;
    }

    .btn-modern {
        padding: 1rem 2rem;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        border: none;
    }

    .btn-primary-modern {
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
        color: white;
        box-shadow: 0 8px 16px rgba(255, 157, 0, 0.3);
    }

    .btn-primary-modern:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(255, 157, 0, 0.4);
        color: white;
    }

    .btn-secondary-modern {
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        border: 2px solid rgba(108, 117, 125, 0.2);
    }

    .btn-secondary-modern:hover {
        background: rgba(108, 117, 125, 0.2);
        color: #2c3e50;
        transform: translateY(-2px);
    }

    @keyframes avatarFloat {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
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
        .profile-title {
            font-size: 2rem;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }
    }

    .profile-header {
        text-align: center;
        margin-bottom: 3rem;
        position: relative;
    }

    .profile-avatar-large {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #ff9d00;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 16px rgba(255, 157, 0, 0.3);
    }

    .profile-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #2c3e50, #34495e);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
    }

    .profile-subtitle {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 1.1rem;
        margin-bottom: 0;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .info-item {
        background: rgba(255, 255, 255, 0.8);
        border-radius: 15px;
        padding: 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
    }

    .info-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .info-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #ff9d00;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
    }

    .info-label i {
        margin-right: 0.5rem;
        width: 20px;
    }

    .info-value {
        font-family: 'Inter', sans-serif;
        color: #2c3e50;
        font-size: 1.1rem;
        font-weight: 500;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-modern {
        padding: 1rem 2rem;
        border-radius: 12px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        border: none;
    }

    .btn-primary-modern {
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
        color: white;
        box-shadow: 0 8px 16px rgba(255, 157, 0, 0.3);
    }

    .btn-primary-modern:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(255, 157, 0, 0.4);
        color: white;
    }

    .btn-secondary-modern {
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        border: 2px solid rgba(108, 117, 125, 0.2);
    }

    .btn-secondary-modern:hover {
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

    @media (max-width: 768px) {
        .profile-card {
            padding: 2rem;
            margin: 1rem;
        }
        
        .profile-title {
            font-size: 2rem;
        }
        
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .action-buttons {
            flex-direction: column;
        }
    }
</style>
@endsection

@section('content')
<!-- Messages Flash -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" style="background: linear-gradient(135deg, #27ae60, #2ecc71); color: white; border: none; border-radius: 15px; box-shadow: 0 8px 16px rgba(46, 204, 113, 0.3); margin-bottom: 2rem; font-family: 'Poppins', sans-serif; font-weight: 500;">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div>
            <div class="profile-header">
                <img src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('images/default-avatar.png') }}" 
                     alt="Profile" class="profile-avatar-large">
                <h1 class="profile-title">{{ $user->prenom }} {{ $user->nom }}</h1>
                <p class="profile-subtitle">{{ $user->Role->name ?? 'Employé' }}</p>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-envelope"></i>
                        Email
                    </div>
                    <div class="info-value">{{ $user->email }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-phone"></i>
                        Téléphone
                    </div>
                    <div class="info-value">{{ $user->telephone ?? 'Non renseigné' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-map-marker-alt"></i>
                        Adresse
                    </div>
                    <div class="info-value">{{ $user->adresse ?? 'Non renseignée' }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">
                        <i class="fas fa-building"></i>
                        Département
                    </div>
                    <div class="info-value">{{ $user->Departement->name ?? 'Non assigné' }}</div>
                </div>
            </div>

            <div class="action-buttons">
                <a href="{{ route('comptable.profile.edit') }}" class="btn-modern btn-primary-modern">
                    <i class="fas fa-edit me-2"></i>
                    Modifier Profil
                </a>
                <a href="{{ route('comptable.profile.photo') }}" class="btn-modern btn-secondary-modern">
                    <i class="fas fa-camera me-2"></i>
                    Changer Photo
                </a>
            </div>
@endsection
