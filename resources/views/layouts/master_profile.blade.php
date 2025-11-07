<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Profil - ProcureFlowr')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Google Fonts - Modern Professional Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* Global Font Settings */
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            font-weight: 400;
            line-height: 1.6;
            letter-spacing: -0.01em;
            margin: 0;
            padding: 0;
            overflow: hidden;
            height: 100vh;
        }

        /* Simple Blurred Background */
        .profile-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            background: rgba(0, 0, 0, 0.3);
            z-index: 1;
        }

        /* Prevent body scroll when modal is open */
        body.profile-modal-open {
            overflow: hidden;
        }

        /* Close Button */
        .close-profile {
            position: fixed;
            top: 2rem;
            right: 2rem;
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1000;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .close-profile:hover {
            background: rgba(255, 255, 255, 1);
            transform: scale(1.1) rotate(90deg);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        .close-profile i {
            font-size: 1.2rem;
            color: #2c3e50;
        }

        /* Profile Container */
        .profile-modal-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 100;
            padding: 2rem;
        }

        /* Profile Card with Scroll */
        .profile-card-scrollable {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow:
                0 50px 100px rgba(0, 0, 0, 0.25),
                0 25px 50px rgba(0, 0, 0, 0.15),
                0 12px 24px rgba(0, 0, 0, 0.1),
                inset 0 2px 0 rgba(255, 255, 255, 0.9);
            border: 2px solid rgba(255, 255, 255, 0.4);
            position: relative;
            overflow: hidden;
            animation: profileModalEntry 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            max-height: 90vh;
            width: 100%;
            max-width: 1000px;
        }

        .profile-card-scrollable::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #ff9d00, #ff6b35, #58d68d, #ff6b35, #ff9d00);
            background-size: 300% 100%;
            animation: profileRainbow 3s ease-in-out infinite;
            border-radius: 24px 24px 0 0;
        }

        /* Scrollable Content */
        .profile-content {
            max-height: calc(90vh - 6px);
            overflow-y: auto;
            padding: 3rem;
            position: relative;
        }

        /* Custom Scrollbar */
        .profile-content::-webkit-scrollbar {
            width: 8px;
        }

        .profile-content::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }

        .profile-content::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #ff9d00, #ff6b35);
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .profile-content::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #ff6b35, #ff9d00);
            box-shadow: 0 0 10px rgba(255, 157, 0, 0.5);
        }

        /* Firefox Scrollbar */
        .profile-content {
            scrollbar-width: thin;
            scrollbar-color: #ff9d00 rgba(0, 0, 0, 0.05);
        }

        /* Animations */
        @keyframes profileModalEntry {
            0% {
                opacity: 0;
                transform: scale(0.8) translateY(-50px);
                filter: blur(10px);
            }
            50% {
                opacity: 0.8;
                transform: scale(1.05) translateY(0);
                filter: blur(2px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
                filter: blur(0px);
            }
        }

        @keyframes profileRainbow {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-modal-container {
                padding: 1rem;
            }
            
            .profile-content {
                padding: 2rem;
                max-height: calc(90vh - 6px);
            }
            
            .close-profile {
                top: 1rem;
                right: 1rem;
                width: 45px;
                height: 45px;
            }
        }

        @yield('styles')
    </style>
</head>
<body>
    <!-- Blurred Background -->
    <div class="profile-background"></div>

    <!-- Close Button -->
    <button class="close-profile" onclick="closeProfile()">
        <i class="fas fa-times"></i>
    </button>

    <!-- Profile Modal Container -->
    <div class="profile-modal-container">
        <div class="profile-card-scrollable">
            <div class="profile-content">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <!-- Profile Modal Scripts -->
    <script>
        // Simple setup on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Add class to body for modal state
            document.body.classList.add('profile-modal-open');

            // Prevent scrolling on background
            document.body.style.overflow = 'hidden';
        });

        function closeProfile() {
            // Animation de sortie
            const modal = document.querySelector('.profile-card-scrollable');
            const background = document.querySelector('.profile-background');

            modal.style.animation = 'profileModalExit 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards';
            background.style.animation = 'fadeOut 0.5s ease-out forwards';

            // Restore body scroll
            document.body.style.overflow = '';
            document.body.classList.remove('profile-modal-open');

            setTimeout(() => {
                window.history.back();
            }, 500);
        }

        // Animation de sortie simple
        const style = document.createElement('style');
        style.textContent = `
            @keyframes profileModalExit {
                0% {
                    opacity: 1;
                    transform: scale(1) translateY(0);
                    filter: blur(0px);
                }
                100% {
                    opacity: 0;
                    transform: scale(0.8) translateY(-50px);
                    filter: blur(10px);
                }
            }

            @keyframes fadeOut {
                from { opacity: 1; }
                to { opacity: 0; }
            }
        `;
        document.head.appendChild(style);

        // Fermer avec Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeProfile();
            }
        });

        // Smooth scroll behavior
        document.querySelector('.profile-content').style.scrollBehavior = 'smooth';
    </script>

    @yield('scripts')
</body>
</html>
