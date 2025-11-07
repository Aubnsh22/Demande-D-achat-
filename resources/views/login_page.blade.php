<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Crestio - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .blue-container{
            background: #eeaeae;
            background: radial-gradient(circle, rgb(238, 174, 174) 0%, rgb(233, 148, 148) 100%);
        }
        .form-control,.btn {
            border-radius: 20px;
        }
        body .blue-container .container.bg-white {
            border-radius: 30px !important;
            background: #f4c9c9;
            background: linear-gradient(195deg, rgb(244, 201, 201) 0%, rgb(230, 227, 227) 67%, rgb(248, 196, 196) 100%) !important;
        }
        .blue-container {
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 20px;
        }
        .image-column {
            background-size: cover;
            background-position: center;
            min-height: 100%;
            border-radius: 20px;
        }
        .mb-3 input{
            background-color: rgb(251, 251, 250);
        }
        .mb-3 label{
            color: gray;
            font-size: 10px;
            margin-left: 15px;
        }
        form {
            padding: 30px;
            margin-top: -40px;
        }
        .logo-main {
            width: 100px;
            height: 100px;
            background: none !important;
            padding: 15px;
            transform: rotate(-5deg);
            transition: all 0.3s ease;
            margin-bottom: -30px;
        }
        .logo-main:hover {
            transform: rotate(0deg) scale(1.05);
        }
        .title h4 {
            position: relative;
            display: inline-block;
        }
        .title h4:after {
            content: '';
            position: absolute;
            width: 50%;
            height: 3px;
            background: linear-gradient(to right, #ff0707, transparent);
            bottom: -5px;
            left: 0;
            border-radius: 3px;
        }
        .toggle-auth {
            color: #666;
            text-align: center;
            font-size: 14px;
            cursor: pointer;
            transition: color 0.3s;
        }
        .toggle-auth strong {
            color: #000000;
            font-weight: 500;
        }
        .toggle-auth:hover {
            color: #333;
        }
        .toggle-auth:hover strong {
            color: #ff0000;
        }
        .alert {
            border-radius: 20px;
            margin-bottom: 20px;
             backdrop-filter: blur(4px) saturate(106%);
    -webkit-backdrop-filter: blur(4px) saturate(106%);
    background-color: rgba(255, 0, 0, 0.38);
        }
    </style>
</head>
<body>
    <div class="blue-container d-flex justify-content-center align-items-center p-3">
        <div class="container bg-white shadow-lg overflow-hidden py-3" style="max-width: 1000px;">
            <div class="row g-0" style="min-height: 600px;">
                <div class="col-lg-5 p-4 p-md-5 d-flex flex-column">
                    <div class="text-center mb-4">
                        <div class="logo-container d-inline-block position-relative">
                            <img src="{{ asset('images/icon.png') }}" alt="Crestio Logo" class="logo-main">
                        </div>
                        <div class="title">
                            <h4 class="mt-3">Se Connecter</h4>
                        </div>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form class="flex-grow-1" action="{{ route('verification_login') }}" method="post">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <p class="toggle-auth">
                            <strong>Mot de passe oublié</strong>
                        </p>

                        <button type="submit" class="btn btn-danger w-100 mt-2 py-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Se Connecter
                        </button>
                    </form>
                </div>

                <div class="col-lg-7 d-none d-lg-flex p-0">
                    <div class="image-column w-100 h-100" style="background-image: url('{{ asset('images/picture..jpeg') }}');">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>