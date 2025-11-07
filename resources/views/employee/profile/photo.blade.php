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

    .current-photo {
        text-align: center;
        margin-bottom: 2rem;
    }

    .current-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #ff9d00;
        box-shadow: 0 8px 16px rgba(255, 157, 0, 0.3);
        margin-bottom: 1rem;
    }

    .current-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #6c757d;
        font-size: 0.9rem;
    }

    .upload-area {
        border: 3px dashed #e9ecef;
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
        position: relative;
        overflow: hidden;
    }

    .upload-area:hover {
        border-color: #ff9d00;
        background: rgba(255, 157, 0, 0.05);
    }

    .upload-area.dragover {
        border-color: #ff6b35;
        background: rgba(255, 157, 0, 0.1);
        transform: scale(1.02);
    }

    .upload-icon {
        font-size: 3rem;
        color: #ff9d00;
        margin-bottom: 1rem;
    }

    .upload-text {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
    }

    .upload-hint {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 0.9rem;
    }

    .file-input {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    .preview-area {
        display: none;
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .preview-image {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #27ae60;
        box-shadow: 0 8px 16px rgba(39, 174, 96, 0.3);
        margin-bottom: 1rem;
    }

    .preview-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #27ae60;
        font-size: 0.9rem;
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
        opacity: 0.5;
        pointer-events: none;
    }

    .submit-btn.active {
        opacity: 1;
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
        .photo-title {
            font-size: 2rem;
        }
        
        .photo-card {
            margin: 1rem;
            border-radius: 20px;
        }
        
        .upload-area {
            padding: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<div>
                    <div class="photo-header">
                        <div class="icon-wrapper">
                            <i class="fas fa-camera"></i>
                        </div>
                        <h1 class="photo-title">Changer Photo</h1>
                        <p class="photo-subtitle">Mettez à jour votre photo de profil</p>
                    </div>

                    <div class="current-photo">
                        <img src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('images/default-avatar.png') }}" 
                             alt="Photo actuelle" class="current-avatar">
                        <div class="current-label">Photo actuelle</div>
                    </div>

                    <form action="{{ route('employee.profile.photo.update') }}" method="POST" enctype="multipart/form-data" id="photoForm">
                        @csrf
                        
                        <div class="upload-area" id="uploadArea">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <div class="upload-text">Cliquez ou glissez votre photo ici</div>
                            <div class="upload-hint">JPG, PNG, GIF jusqu'à 2MB</div>
                            <input type="file" name="profile_photo" id="photoInput" class="file-input" accept="image/*" required>
                        </div>

                        @error('profile_photo')
                            <div class="text-danger mb-3 text-center">{{ $message }}</div>
                        @enderror

                        <div class="preview-area" id="previewArea">
                            <img src="" alt="Aperçu" class="preview-image" id="previewImage">
                            <div class="preview-label">Nouvelle photo</div>
                        </div>

                        <button type="submit" class="submit-btn" id="submitBtn">
                            <i class="fas fa-save me-2"></i>
                            Enregistrer la photo
                        </button>
                    </form>

                    @if($user->profile_photo)
                        <form action="{{ route('employee.profile.photo.delete') }}" method="POST" style="margin-top: 1rem;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre photo de profil ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cancel-btn" style="background: linear-gradient(135deg, #e74c3c, #c0392b); color: white; border: none;">
                                <i class="fas fa-trash me-2"></i>
                                Supprimer la photo
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('employee.profile') }}" class="cancel-btn" style="margin-top: 1rem; display: inline-block;">
                        <i class="fas fa-times me-2"></i>
                        Retour au profil
                    </a>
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
