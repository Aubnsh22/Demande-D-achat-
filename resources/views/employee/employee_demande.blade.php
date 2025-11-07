@extends('layouts.master_employee')

@section('title', 'Effectuer Un Achat - ProcureFlowr')

@section('styles')
<style>
    .purchase-container {
        min-height: 100vh;
        position: relative;
        overflow: hidden;
        padding-top: 0; /* Removed padding since form is centered */
    }

    .purchase-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: url("{{ asset('images/background3.png') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        z-index: 1;
        
    }

    .form-card {
        width: 100%;
        max-width: 400px;
        margin: 0 auto;
         backdrop-filter: blur(5px) saturate(500%);
    -webkit-backdrop-filter: blur(5px) saturate(200%);
    background-color: rgba(255, 255, 255, 0.912);
        border-radius: 20px ;
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.811);
        animation: slideInUp 0.8s ease-out;
        position: fixed; /* Changed from relative to fixed for centering */
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%); /* Center horizontally and vertically */
        z-index: 2;
        overflow: hidden;
        padding: 1.25rem;
        border:2px solid white;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #ff0000, #ff3535, #ff0000);
        background-size: 200% 100%;
        animation: shimmer 3s ease-in-out infinite;
    }

    .form-header {
        text-align: center;
        margin-bottom: 1.5rem;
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
        margin-bottom: 0.4rem;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    .form-subtitle {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 1rem;
        font-weight: 400;
        letter-spacing: -0.01em;
    }

    .form-group {
        margin-bottom: 1.2rem;
        position: relative;
    }

    .form-label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.9rem;
        margin-bottom: 0.6rem;
        display: block;
        letter-spacing: -0.01em;
        position: relative;
        
        
    }

    .form-label::after {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 0;
        width: 25px;
        height: 2px;
        background: linear-gradient(90deg, #ff0000, #ff3535);
        border-radius: 1px;
    }

    .form-control-modern {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        font-weight: 400;
        color: #2c3e50;
          backdrop-filter: blur(25px) saturate(200%);
    -webkit-backdrop-filter: blur(25px) saturate(200%);
    background-color: rgba(255, 255, 255, 0);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        
        letter-spacing: -0.01em;
        
    }

    .form-control-modern:focus {
        outline: none;
        border-color: #ff0000;
        box-shadow:
            0 0 0 3px rgba(255, 157, 0, 0.1),
            0 6px 12px rgba(255, 157, 0, 0.15);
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
        padding: 1rem 1.5rem;
        background: linear-gradient(135deg, #ff0000, #ff3535);
        border: none;
        border-radius: 10px;
        color: white;
        font-family: 'Poppins', sans-serif;
        font-size: 1rem;
        font-weight: 600;
        letter-spacing: -0.01em;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 6px 12px rgba(255, 0, 0, 0.629);
    }

    .submit-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 0, 0, 0.2), transparent);
        transition: left 0.5s;
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 9px 18px rgba(255, 0, 0, 0.813);
    }

    .submit-btn:hover::before {
        left: 100%;
    }

    .submit-btn:active {
        transform: translateY(-1px);
    }

    .icon-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #ff0000, #ff3535);
        border-radius: 14px;
        margin: 0 auto 1.2rem;
        box-shadow: 0 6px 12px rgba(255, 0, 0, 0.3);
    }

    .icon-wrapper i {
        font-size: 1.3rem;
        color: white;
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translate(-50%, -30%) scale(0.95); /* Adjusted for centering */
        }
        to {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }
    }

    @keyframes shimmer {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    /* Success Notification Styles (Unchanged) */
    .success-notification {
        position: fixed;
        top: 50vh;
        left: 50vw;
        transform: translate(-50%, -50%);
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.85));
        backdrop-filter: blur(30px);
        border-radius: 32px;
        padding: 3.5rem;
        box-shadow:
            0 50px 100px rgba(0, 0, 0, 0.25),
            0 25px 50px rgba(0, 0, 0, 0.15),
            0 12px 24px rgba(0, 0, 0, 0.1),
            inset 0 2px 0 rgba(255, 255, 255, 0.9),
            inset 0 -2px 0 rgba(0, 0, 0, 0.05);
        border: 2px solid rgba(255, 255, 255, 0.4);
        z-index: 99999;
        text-align: center;
        max-width: 550px;
        width: 90%;
        animation: successSpectacularEntry 1.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        margin: 0;
    }

    .success-notification::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, #27ae60, #2ecc71, #58d68d, #2ecc71, #27ae60);
        background-size: 300% 100%;
        animation: successRainbow 3s ease-in-out infinite;
        border-radius: 32px 32px 0 0;
    }

    .success-notification::after {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: conic-gradient(from 0deg, transparent, rgba(46, 204, 113, 0.1), transparent);
        animation: successRotate 4s linear infinite;
        z-index: -1;
    }

    .success-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: radial-gradient(circle at center, rgba(255, 145, 0, 0.15), rgba(0, 0, 0, 0.7));
        backdrop-filter: blur(12px);
        z-index: 99998;
        animation: overlaySpectacular 0.8s ease-out;
        margin: 0;
        padding: 0;
    }

    .success-particles {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        pointer-events: none;
        z-index: 100000;
        margin: 0;
        padding: 0;
    }

    .particle {
        position: absolute;
        width: 8px;
        height: 8px;
        background: linear-gradient(45deg, #27ae60, #2ecc71);
        border-radius: 50%;
        animation: particleFloat 3s ease-out infinite;
        box-shadow: 0 0 10px rgba(46, 204, 113, 0.6);
    }

    .particle:nth-child(1) { top: 20%; left: 10%; animation-delay: 0s; }
    .particle:nth-child(2) { top: 30%; left: 80%; animation-delay: 0.5s; }
    .particle:nth-child(3) { top: 60%; left: 15%; animation-delay: 1s; }
    .particle:nth-child(4) { top: 70%; left: 85%; animation-delay: 1.5s; }
    .particle:nth-child(5) { top: 40%; left: 50%; animation-delay: 2s; }
    .particle:nth-child(6) { top: 80%; left: 30%; animation-delay: 0.3s; }
    .particle:nth-child(7) { top: 25%; left: 70%; animation-delay: 0.8s; }
    .particle:nth-child(8) { top: 55%; left: 90%; animation-delay: 1.3s; }

    .success-icon-container {
        position: relative;
        margin-bottom: 2rem;
    }

    .success-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        animation: successIconBounce 1s cubic-bezier(0.68, -0.55, 0.265, 1.55) 0.5s both;
        box-shadow:
            0 20px 40px rgba(46, 204, 113, 0.4),
            0 0 0 0 rgba(46, 204, 113, 0.7);
        position: relative;
        overflow: hidden;
    }

    .success-icon::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        animation: iconShine 2s ease-in-out infinite;
    }

    .success-icon i {
        font-size: 2.5rem;
        color: white;
        z-index: 2;
        position: relative;
        animation: checkmarkDraw 0.8s ease-out 0.8s both;
    }

    .success-ripple {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 100px;
        height: 100px;
        border: 3px solid rgba(46, 204, 113, 0.6);
        border-radius: 50%;
        transform: translate(-50%, -50%);
        animation: successRipple 2s ease-out infinite;
    }

    .success-ripple:nth-child(2) {
        animation-delay: 0.5s;
    }

    .success-ripple:nth-child(3) {
        animation-delay: 1s;
    }

    .success-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #2c3e50, #34495e);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
        letter-spacing: -0.02em;
        animation: titleSlideUp 0.8s ease-out 0.6s both;
        position: relative;
    }

    .success-title::after {
        content: '✨';
        position: absolute;
        right: -40px;
        top: -10px;
        font-size: 1.5rem;
        animation: sparkle 2s ease-in-out infinite;
    }

    .success-message {
        font-family: 'Inter', sans-serif;
        color: #6c757d;
        font-size: 1.2rem;
        margin-bottom: 2.5rem;
        line-height: 1.6;
        animation: messageSlideUp 0.8s ease-out 0.8s both;
        opacity: 0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .form-card {
            max-width: 350px; /* Slightly smaller for mobile */
            padding: 1rem;
            border-radius: 16px;
        }

        .form-title {
            font-size: 2rem;
        }

        .form-subtitle {
            font-size: 0.9rem;
        }

        .form-control-modern {
            padding: 0.7rem 0.875rem;
            font-size: 0.9rem;
        }

        .submit-btn {
            padding: 0.8rem 1.25rem;
            font-size: 0.9rem;
        }

        .icon-wrapper {
            width: 45px;
            height: 45px;
        }

        .icon-wrapper i {
            font-size: 1.2rem;
        }

        .success-notification {
            padding: 2rem;
            margin: 1rem;
        }

        .success-title {
            font-size: 2rem;
        }

        .success-icon {
            width: 80px;
            height: 80px;
        }
    }

    /* Force perfect centering for success notification */
    .success-notification {
        position: fixed !important;
        top: 50vh !important;
        left: 50vw !important;
        transform: translate(-50%, -50%) !important;
        z-index: 999999 !important;
        margin: 0 !important;
        box-sizing: border-box !important;
    }

    .success-overlay {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 999998 !important;
        margin: 0 !important;
        padding: 0 !important;
        box-sizing: border-box !important;
    }

    .success-particles {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 1000000 !important;
        margin: 0 !important;
        padding: 0 !important;
        box-sizing: border-box !important;
        pointer-events: none !important;
    }

    /* Animations */
    @keyframes successSpectacularEntry {
        0% {
            opacity: 0;
            transform: translate(-50%, -50%) scale(0.3) rotateY(180deg) rotateX(45deg);
            filter: blur(20px);
            top: 50vh;
            left: 50vw;
        }
        50% {
            opacity: 0.8;
            transform: translate(-50%, -50%) scale(1.1) rotateY(0deg) rotateX(0deg);
            filter: blur(5px);
            top: 50vh;
            left: 50vw;
        }
        100% {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1) rotateY(0deg) rotateX(0deg);
            filter: blur(0px);
            top: 50vh;
            left: 50vw;
        }
    }

    @keyframes overlaySpectacular {
        0% { opacity: 0; backdrop-filter: blur(0px); }
        100% { opacity: 1; backdrop-filter: blur(12px); }
    }

    @keyframes successRainbow {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    @keyframes successRotate {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes particleFloat {
        0% { opacity: 0; transform: translateY(0px) scale(0); }
        20% { opacity: 1; transform: translateY(-20px) scale(1); }
        80% { opacity: 1; transform: translateY(-40px) scale(1); }
        100% { opacity: 0; transform: translateY(-60px) scale(0); }
    }

    @keyframes successIconBounce {
        0% { opacity: 0; transform: scale(0) rotate(-180deg); }
        50% { opacity: 1; transform: scale(1.3) rotate(0deg); }
        70% { transform: scale(0.9) rotate(0deg); }
        100% { opacity: 1; transform: scale(1) rotate(0deg); }
    }

    @keyframes iconShine {
        0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
        100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
    }

    @keyframes checkmarkDraw {
        0% { opacity: 0; transform: scale(0); }
        50% { opacity: 1; transform: scale(1.2); }
        100% { opacity: 1; transform: scale(1); }
    }

    @keyframes successRipple {
        0% { width: 100px; height: 100px; opacity: 1; }
        100% { width: 300px; height: 300px; opacity: 0; }
    }

    @keyframes titleSlideUp {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    @keyframes messageSlideUp {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    @keyframes sparkle {
        0%, 100% { transform: scale(1) rotate(0deg); opacity: 1; }
        50% { transform: scale(1.2) rotate(180deg); opacity: 0.7; }
    }

    @keyframes successSlideOut {
        0% { opacity: 1; transform: translate(-50%, -50%) scale(1) rotateY(0deg); }
        100% { opacity: 0; transform: translate(-50%, -50%) scale(0.8) rotateY(-90deg); filter: blur(10px); }
    }

    @keyframes fadeOut {
        0% { opacity: 1; }
        100% { opacity: 0; }
    }
</style>
@endsection

@section('content')
<div class="purchase-container">
    <div class="form-card">
        <div class="form-header">
            <div class="icon-wrapper">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h1 class="form-title">Effectuer Un Achat</h1>
            <p class="form-subtitle">Décrivez votre demande d'achat en détail</p>
        </div>

        <form action="{{ route('demande_regitrer') }}" method="post">
            @csrf
            <div class="form-group">
                <label for="titre" class="form-label">
                    <i class="fas fa-tag me-2"></i>Titre de la demande
                </label>
                <input
                    type="text"
                    name="titre"
                    id="titre"
                    class="form-control-modern"
                    placeholder="Ex: Fournitures de bureau, Équipement informatique..."
                    required
                >
            </div>

            <div class="form-group">
                <label for="description" class="form-label">
                    <i class="fas fa-align-left me-2"></i>Description détaillée
                </label>
                <textarea
                    name="description"
                    id="description"
                    class="form-control-modern textarea-modern"
                    placeholder="Décrivez précisément vos besoins, quantités, spécifications techniques, délais souhaités..."
                    required
                ></textarea>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fas fa-paper-plane me-2"></i>
                Soumettre la demande
            </button>
        </form>
    </div>
</div>

<!-- Success Notification -->
@if(session('success'))
<div class="success-overlay" id="successOverlay"></div>
<div class="success-particles" id="successParticles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
</div>
<div class="success-notification" id="successNotification">
    <div class="success-icon-container">
        <div class="success-ripple"></div>
        <div class="success-ripple"></div>
        <div class="success-ripple"></div>
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
    </div>

    <h2 class="success-title">Demande Créée !</h2>
    <p class="success-message">{{ session('success') }}</p>

    <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="{{ route('employee_consultation') }}" class="btn btn-warning btn-lg px-4 py-3" style="border-radius: 15px; font-family: 'Poppins', sans-serif; font-weight: 600; box-shadow: 0 8px 16px rgba(255, 119, 0, 0.3); transition: all 0.3s ease;">
            <i class="fas fa-eye me-2"></i>
            Voir Mes Demandes
        </a>
        <button class="btn btn-outline-secondary btn-lg px-4 py-3" onclick="closeNotification()" style="border-radius: 15px; font-family: 'Poppins', sans-serif; font-weight: 600; transition: all 0.3s ease;">
            <i class="fas fa-times me-2"></i>
            Fermer
        </button>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const notification = document.getElementById('successNotification');
    const overlay = document.getElementById('successOverlay');
    const particles = document.getElementById('successParticles');

    if (notification) {
        // Force perfect centering
        forceCenterNotification(notification);

        // Add confetti effect
        createConfetti();

        // Auto-close after 12 seconds
        setTimeout(() => {
            closeNotification();
        }, 12000);

        // Close on overlay click
        if (overlay) {
            overlay.addEventListener('click', closeNotification);
        }

        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && notification.style.display !== 'none') {
                closeNotification();
            }
        });

        // Add pulse effect to success button
        const successBtn = notification.querySelector('.btn-success');
        if (successBtn) {
            setInterval(() => {
                successBtn.style.transform = 'scale(1.05)';
                setTimeout(() => {
                    successBtn.style.transform = 'scale(1)';
                }, 200);
            }, 4000);
        }

        // Add sound effect (optional)
        playSuccessSound();
    }
});

function forceCenterNotification(notification) {
    notification.style.position = 'fixed';
    notification.style.top = '50vh';
    notification.style.left = '50vw';
    notification.style.transform = 'translate(-50%, -50%)';
    notification.style.zIndex = '999999';
    notification.style.margin = '0';
    notification.style.boxSizing = 'border-box';

    window.addEventListener('resize', function() {
        notification.style.top = '50vh';
        notification.style.left = '50vw';
        notification.style.transform = 'translate(-50%, -50%)';
    });

    setTimeout(() => {
        notification.style.top = '50vh';
        notification.style.left = '50vw';
        notification.style.transform = 'translate(-50%, -50%)';
    }, 100);
}

function createConfetti() {
    const colors = ['#27ae60', '#2ecc71', '#58d68d', '#85c1e9', '#f7dc6f'];
    const confettiContainer = document.createElement('div');
    confettiContainer.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 10001;
    `;
    document.body.appendChild(confettiContainer);

    for (let i = 0; i < 50; i++) {
        const confetti = document.createElement('div');
        confetti.style.cssText = `
            position: absolute;
            width: 10px;
            height: 10px;
            background: ${colors[Math.floor(Math.random() * colors.length)]};
            top: -10px;
            left: ${Math.random() * 100}%;
            animation: confettiFall ${2 + Math.random() * 3}s linear forwards;
            transform: rotate(${Math.random() * 360}deg);
            border-radius: ${Math.random() > 0.5 ? '50%' : '0'};
        `;
        confettiContainer.appendChild(confetti);
    }

    setTimeout(() => {
        confettiContainer.remove();
    }, 5000);
}

function playSuccessSound() {
    try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();

        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);

        oscillator.frequency.setValueAtTime(523.25, audioContext.currentTime); // C5
        oscillator.frequency.setValueAtTime(659.25, audioContext.currentTime + 0.1); // E5
        oscillator.frequency.setValueAtTime(783.99, audioContext.currentTime + 0.2); // G5

        gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);

        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.5);
    } catch (e) {
        console.log('Audio not supported');
    }
}

function closeNotification() {
    const notification = document.getElementById('successNotification');
    const overlay = document.getElementById('successOverlay');
    const particles = document.getElementById('successParticles');

    if (notification) {
        notification.style.animation = 'successSlideOut 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards';

        if (overlay) {
            overlay.style.animation = 'fadeOut 0.6s ease-out forwards';
        }

        if (particles) {
            particles.style.animation = 'fadeOut 0.6s ease-out forwards';
        }

        setTimeout(() => {
            if (notification) notification.remove();
            if (overlay) overlay.remove();
            if (particles) particles.remove();
        }, 600);
    }
}

const confettiStyle = document.createElement('style');
confettiStyle.textContent = `
    @keyframes confettiFall {
        0% { transform: translateY(-100vh) rotate(0deg); opacity: 1; }
        100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
    }
`;
document.head.appendChild(confettiStyle);

document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 12px 24px rgba(0, 0, 0, 0.15)';
        });

        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 8px 16px rgba(0, 0, 0, 0.1)';
        });
    });
});
</script>
@endsection