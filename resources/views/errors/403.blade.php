<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès non autorisé</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-container {
            text-align: center;
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 500px;
        }
        .error-icon {
            font-size: 5rem;
            color: #dc3545;
            margin-bottom: 1rem;
        }
        .error-code {
            font-size: 4rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <i class="bi bi-shield-exclamation error-icon"></i>
        <div class="error-code">403</div>
        <h2 class="mb-3">Accès non autorisé</h2>
        <p class="text-muted mb-4">Vous n'avez pas les permissions nécessaires pour accéder à cette page.</p>
        
        @if(session('error'))
            <div class="alert alert-warning">
                {{ session('error') }}
            </div>
        @endif
        
        @auth
            <a href="{{ 
                auth()->user()->role_id == 1 ? route('employee.home') : 
                (auth()->user()->role_id == 2 ? route('responsable.home') : 
                (auth()->user()->role_id == 3 ? route('directeur.home') : 
                (auth()->user()->role_id == 4 ? route('service_achat.home') : 
                (auth()->user()->role_id == 5 ? route('admin.home') : 
                (auth()->user()->role_id == 6 ? route('comptable.home') : route('login'))))))
            }}" class="btn btn-primary">
                <i class="bi bi-house-door me-2"></i>Retour au tableau de bord
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">
                <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
            </a>
        @endauth
    </div>
</body>
</html>
