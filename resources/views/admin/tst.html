@extends('layouts.master_admin')

@section('content')
<style>
    body {
        margin: 0;
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #1c2526 0%, #2c3e50 100%);
        position: relative;
    }

    .container {
        position: relative;
        z-index: 2;
        padding-top: 40px;
        animation: fadeInDown 0.8s ease-out;
    }

    .container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="dots" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="1" fill="rgba(255,157,0,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23dots)"/></svg>');
        opacity: 0.4;
        z-index: 1;
    }

    .user-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 1.5rem;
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

    .user-card:nth-child(1) { animation-delay: 0.1s; }
    .user-card:nth-child(2) { animation-delay: 0.2s; }
    .user-card:nth-child(3) { animation-delay: 0.3s; }
    .user-card:nth-child(4) { animation-delay: 0.4s; }
    .user-card:nth-child(5) { animation-delay: 0.5s; }
    .user-card:nth-child(n+6) { animation-delay: 0.6s; }

    .user-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #ff9d00, #ff6b35);
        border-radius: 20px 20px 0 0;
        z-index: 1;
    }

    .user-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow:
            0 30px 60px rgba(0, 0, 0, 0.15),
            0 12px 24px rgba(0, 0, 0, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);
    }

    .card-header {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 1rem;
    }

    .badge {
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .bg-success {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
        box-shadow: 0 4px 8px rgba(39, 174, 96, 0.3);
    }

    .bg-danger {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        box-shadow: 0 4px 8px rgba(231, 76, 60, 0.3);
    }

    .card-body {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        font-family: 'Inter', sans-serif;
        color: #5a6c7d;
        font-size: 0.95rem;
    }

    .nom_prenom, .email_telephone {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    label {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    h5 {
        font-family: 'Poppins', sans-serif;
        font-size: 1rem;
        font-weight: 600;
        color: #2c3e50;
        margin: 0;
    }

    /* Enhanced Pagination Styles */
    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 3rem;
        margin-bottom: 2rem;
       
    }

    .pagination {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 12px;
        padding: 0.8rem 1.2rem;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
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
        gap: 0.5rem;
        padding: 0.6rem 1rem;
        min-width: 40px;
        font-family: 'Poppins', sans-serif;
        font-size: 0.9rem;
        font-weight: 500;
        color: #2c3e50;
        
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .pagination a i {
        font-size: 0.8rem;
        transition: all 0.3s ease;
    }

    .pagination a:hover {
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(255, 157, 0, 0.3);
    }

    .pagination a:hover i {
        color: white;
    }

    .pagination .active span {
        background: linear-gradient(135deg, #ff9d00, #ff6b35);
        color: white;
        font-weight: 600;
        box-shadow: 0 4px 8px rgba(255, 157, 0, 0.3);
    }

    .pagination .disabled span {
        color: #adb5bd;
        opacity: 0.6;
        cursor: not-allowed;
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

    @media (max-width: 768px) {
        .card-body {
            grid-template-columns: 1fr;
        }

        .pagination {
            padding: 0.6rem;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 0.5rem 0.8rem;
            min-width: 36px;
            font-size: 0.85rem;
        }
    }
</style>

<div class="container">
    @if ($users->isEmpty())
    <div class="empty-state" style="text-align: center; padding: 4rem 2rem;">
        <div class="empty-icon" style="font-size: 4rem; color: rgba(255, 255, 255, 0.3); margin-bottom: 1rem;">
            <i class="fas fa-users"></i>
        </div>
        <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: rgba(255, 255, 255, 0.8); margin-bottom: 0.5rem;">Aucun utilisateur trouvé</h2>
        <p style="font-family: 'Inter', sans-serif; color: rgba(255, 255, 255, 0.6); font-size: 1.1rem;">Il n'y a pas d'utilisateurs à afficher pour le moment.</p>
    </div>
    @else
    <div class="row g-4">
        @foreach ($users as $user)
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="user-card">
                <div class="card-header">
                    @if ($user->is_active == 0)
                    <span class="badge bg-success"><i class="fas fa-circle"></i> En ligne</span>
                    @else
                    <span class="badge bg-danger"><i class="fas fa-circle"></i> Hors Ligne</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="nom_prenom">
                        <label for="name"><i class="fas fa-user"></i> Nom:</label>
                        <h5>{{ $user->nom }}</h5>
                        <label for="prenom"><i class="fas fa-id-card"></i> Prénom:</label>
                        <h5>{{ $user->prenom }}</h5>
                    </div>
                    <div class="email_telephone">
                        <label for="email"><i class="fas fa-envelope"></i> Email:</label>
                        <h5>{{ $user->email }}</h5>
                        <label for="telephone"><i class="fas fa-phone"></i> Téléphone:</label>
                        <h5>{{ $user->telephone }}</h5>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Working Pagination -->
    <div class="pagination-container">
    {{ $users->links('vendor.pagination.custom') }}
</div>
    @endif
</div>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script>
    // Add animation to cards when they come into view
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.user-card');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });

        // Ensure pagination links work properly
        document.querySelectorAll('.pagination a').forEach(link => {
            link.addEventListener('click', function(e) {
                if (!this.getAttribute('href') || this.parentElement.classList.contains('disabled')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
@endsection