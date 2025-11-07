@extends('layouts.master_profile')

@section('title', 'Changer Photo - ProcureFlowr')

@section('styles')
<style>

    .photo-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="camera" width="50" height="50" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="2" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23camera)"/></svg>');
        opacity: 0.3;
        z-index: 1;
    }

    .photo-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        box-shadow:
            0 32px 64px rgba(0, 0, 0, 0.15),
            0 16px 32px rgba(0, 0, 0, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.8);
        border: 1px solid rgba(255, 255, 255, 0.2);
        position: relative;
        z-index: 2;
        overflow: hidden;
        animation: slideInUp 0.8s ease-out;
        width: 700px;
        max-width: 95%;
        margin: 0 auto;
    }

    .photo-card::before {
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

    .photo-header {
        text-align: center;
        margin-bottom: 2rem;
        position: relative;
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

    .photo-title {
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

    .photo-subtitle {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 1.1rem;
        font-weight: 400;
        letter-spacing: -0.01em;
        margin-bottom: 2rem;
    }

    .current-photo-section {
        text-align: center;
        margin-bottom: 2rem;
        animation: slideInUp 0.6s ease-out 0.2s both;
    }

    .current-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #ff9d00;
        margin-bottom: 1rem;
        box-shadow: 0 8px 16px rgba(255, 157, 0, 0.3);
        animation: avatarFloat 3s ease-in-out infinite;
        transition: all 0.3s ease;
    }

    .current-avatar:hover {
        transform: scale(1.05);
        box-shadow: 0 12px 24px rgba(255, 157, 0, 0.4);
    }

    .current-photo-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #6c757d;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .photo-content {
        padding: 0 3rem 3rem;
    }

    .upload-section {
        animation: slideInUp 0.6s ease-out 0.4s both;
    }

    .upload-area {
        border: 3px dashed #ff9d00;
        border-radius: 20px;
        padding: 3rem 2rem;
        text-align: center;
        margin-bottom: 2rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: linear-gradient(135deg, rgba(255, 157, 0, 0.05), rgba(255, 107, 53, 0.05));
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .upload-area::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .upload-area:hover {
        border-color: #ff6b35;
        background: linear-gradient(135deg, rgba(255, 157, 0, 0.1), rgba(255, 107, 53, 0.1));
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(255, 157, 0, 0.2);
    }

    .upload-area:hover::before {
        left: 100%;
    }

    .upload-area.dragover {
        border-color: #ff6b35;
        background: linear-gradient(135deg, rgba(255, 157, 0, 0.15), rgba(255, 107, 53, 0.15));
        transform: scale(1.02);
        box-shadow: 0 20px 40px rgba(255, 157, 0, 0.3);
    }

    .upload-icon {
        font-size: 4rem;
        color: #ff9d00;
        margin-bottom: 1.5rem;
        animation: iconBounce 2s ease-in-out infinite;
    }

    .upload-text {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        color: #2c3e50;
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
        letter-spacing: -0.01em;
    }

    .upload-hint {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 1rem;
        margin-bottom: 0.5rem;
        line-height: 1.5;
    }

    .upload-formats {
        font-family: 'Inter', sans-serif;
        color: #95a5a6;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .file-input {
        display: none;
    }

    .preview-section {
        display: none;
        text-align: center;
        margin-bottom: 2rem;
        animation: slideInUp 0.6s ease-out both;
    }

    .preview-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #27ae60;
        font-size: 1rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .preview-label i {
        margin-right: 0.5rem;
        font-size: 1.2rem;
    }

    .preview-image {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #27ae60;
        box-shadow: 0 8px 16px rgba(39, 174, 96, 0.3);
        animation: previewPulse 2s ease-in-out infinite;
    }

    .action-buttons {
        animation: slideInUp 0.6s ease-out 0.6s both;
    }

    .submit-btn {
        width: 100%;
        padding: 1.25rem 2rem;
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
        border: none;
        border-radius: 15px;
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
        opacity: 0.6;
        transform: translateY(10px);
        pointer-events: none;
    }

    .submit-btn.active {
        opacity: 1;
        transform: translateY(0);
        pointer-events: all;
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

    .delete-btn {
        width: 100%;
        padding: 1rem 2rem;
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        border: none;
        border-radius: 15px;
        color: white;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 1rem;
        box-shadow: 0 8px 16px rgba(231, 76, 60, 0.3);
    }

    .delete-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(231, 76, 60, 0.4);
    }

    .cancel-btn {
        width: 100%;
        padding: 1rem 2rem;
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        border: 2px solid rgba(108, 117, 125, 0.2);
        border-radius: 15px;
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

    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    @keyframes avatarFloat {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    @keyframes iconPulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    @keyframes iconBounce {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    @keyframes previewPulse {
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
        .photo-card {
            width: 95%;
            margin: 1rem auto;
        }

        .photo-header {
            padding: 2rem 2rem 1.5rem;
        }

        .photo-content {
            padding: 0 2rem 2rem;
        }

        .photo-title {
            font-size: 2rem;
        }

        .upload-area {
            padding: 2rem 1rem;
        }
    }
</style>
@endsection

@section('content')
<div class="photo-header">
    <div class="icon-wrapper">
        <i class="fas fa-camera"></i>
    </div>
    <h1 class="photo-title">Changer Photo</h1>
    <p class="photo-subtitle">Mettez à jour votre photo de profil</p>
</div>

<div class="current-photo-section">
    <img src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('images/default-avatar.png') }}"
         alt="Photo actuelle" class="current-avatar">
    <div class="current-photo-label">Photo actuelle</div>
</div>

<div class="upload-section">
    <form action="{{ route('responsable.profile.photo.update') }}" method="POST" enctype="multipart/form-data" id="photoForm">
        @csrf

        <div class="upload-area" id="uploadArea" onclick="document.getElementById('photoInput').click()">
            <div class="upload-icon">
                <i class="fas fa-cloud-upload-alt"></i>
            </div>
            <div class="upload-text">Cliquez pour choisir une photo</div>
            <div class="upload-hint">ou glissez-déposez votre image ici</div>
            <div class="upload-formats">JPG, PNG, GIF - Max 2MB</div>
        </div>

        <input type="file"
               class="file-input"
               id="photoInput"
               name="profile_photo"
               accept="image/*"
               required>

        @error('profile_photo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div class="preview-section" id="previewArea">
            <div class="preview-label">
                <i class="fas fa-check-circle"></i>
                Aperçu de la nouvelle photo
            </div>
            <img src="" alt="Aperçu" class="preview-image" id="previewImage">
        </div>

        <div class="action-buttons">
            <button type="submit" class="submit-btn" id="submitBtn">
                <i class="fas fa-upload me-2"></i>
                Télécharger la photo
            </button>
        </div>
    </form>

    @if($user->profile_photo)
    <form action="{{ route('responsable.profile.photo.delete') }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre photo de profil ?')">
        @csrf
        @method('DELETE')

        <button type="submit" class="delete-btn">
            <i class="fas fa-trash me-2"></i>
            Supprimer la photo actuelle
        </button>
    </form>
    @endif

    <a href="{{ route('responsable.profile') }}" class="cancel-btn">
        <i class="fas fa-arrow-left me-2"></i>
        Retour au profil
    </a>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const uploadArea = document.getElementById('uploadArea');
    const photoInput = document.getElementById('photoInput');
    const previewArea = document.getElementById('previewArea');
    const previewImage = document.getElementById('previewImage');
    const submitBtn = document.getElementById('submitBtn');

    // Drag and drop functionality
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('dragover');

        const files = e.dataTransfer.files;
        if (files.length > 0) {
            photoInput.files = files;
            handleFileSelect(files[0]);
        }
    });

    // File input change
    photoInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            handleFileSelect(e.target.files[0]);
        }
    });

    function handleFileSelect(file) {
        // Validate file type
        if (!file.type.startsWith('image/')) {
            alert('Veuillez sélectionner un fichier image.');
            return;
        }

        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('La taille du fichier ne doit pas dépasser 2MB.');
            return;
        }

        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            previewArea.style.display = 'block';
            submitBtn.classList.add('active');
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection
