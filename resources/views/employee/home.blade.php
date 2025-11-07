
@extends('layouts.master_employee')

@section('title', 'Employee Home - ProcureFlowr')

@section('styles')

<style>
        .home{
            position: relative;
            height: 100vh;
            overflow: hidden;
            padding-top: 80px;
        }

        .background-layer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0;
            animation: fadeInUp 1.5s ease-out forwards;
        }

        .background-person {
            background-image: url('{{ asset('images/PERSON.png') }}');
            z-index: 3;
            animation: fadeInUp 1.5s ease-out forwards;
        }
        

        .background-left {
            background-image: url('{{ asset('images/LEFT.png') }}');
            z-index: 2;
            animation: fadeInUp 1.5s ease-out forwards;
        }

        .background-right {
            background-image: url('{{ asset('images/RIGHT.png') }}');
            z-index: 1;
            animation: fadeInUp 1.5s ease-out forwards;
        }

        .name{
            position: absolute;
            transform: rotate(-5deg);
            z-index: 100;
            top: 100px;
            left: 450px;
            opacity: 0;
            animation: modernNameEntry 1.2s cubic-bezier(0.175, 0.885, 0.32, 1.275) 1s forwards;
            border-radius: 25px;
            border: 3px solid transparent;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.85));
            backdrop-filter: blur(20px);
            box-shadow:
                0 20px 40px rgba(255, 157, 0, 0.3),
                0 10px 20px rgba(0, 0, 0, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            letter-spacing: -0.02em;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .name::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, #ff0000, #ff3535);
            border-radius: 25px;
            z-index: -1;
            transform: scale(0);
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .name::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transform: translateX(-100%) translateY(-100%) rotate(45deg);
            transition: transform 0.6s ease;
        }

        .name-text {
            position: relative;
            z-index: 2;
            background: linear-gradient(135deg, #ff0000, #ff3535);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            transition: all 0.4s ease;
        }
        .name:hover {
            transform: rotate(0deg) translateY(-8px) scale(1.05);
            box-shadow:
                0 30px 60px rgba(255, 157, 0, 0.4),
                0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .name:hover::before {
            transform: scale(1);
        }

        .name:hover::after {
            transform: translateX(100%) translateY(100%) rotate(45deg);
        }

        .name:hover .name-text {
            -webkit-text-fill-color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .deuxiemme{
            position: absolute;
            z-index: 0 !important;
        }

        .text-content {
            opacity: 0;
            transform: translateY(50px);
            animation: slideInUp 1s ease-out forwards;
            text-shadow: 0px 0px 10px rgba(0,0,0,0.5);
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 0.85;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .text-content:nth-child(1) {
            animation-delay: 0.5s;
        }

        .text-content:nth-child(2) {
            animation-delay: 0.6s;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0px);
            }
        }

        @keyframes modernNameEntry {
            0% {
                opacity: 0;
                transform: rotate(-45deg) translateY(-100px) translateX(-100px) scale(0.3);
                filter: blur(20px);
            }
            30% {
                opacity: 0.7;
                transform: rotate(-15deg) translateY(-20px) translateX(-20px) scale(0.8);
                filter: blur(5px);
            }
            60% {
                opacity: 0.9;
                transform: rotate(-8deg) translateY(10px) translateX(10px) scale(1.1);
                filter: blur(2px);
            }
            80% {
                opacity: 1;
                transform: rotate(-3deg) translateY(-5px) translateX(-5px) scale(0.95);
                filter: blur(0px);
            }
            100% {
                opacity: 1;
                transform: rotate(-5deg) translateY(0) translateX(0) scale(1);
                filter: blur(0px);
            }
        }

        @keyframes nameGlow {
            0%, 100% {
                box-shadow:
                    0 20px 40px rgba(255, 157, 0, 0.3),
                    0 10px 20px rgba(0, 0, 0, 0.1);
            }
            50% {
                box-shadow:
                    0 25px 50px rgba(255, 157, 0, 0.5),
                    0 15px 30px rgba(0, 0, 0, 0.15),
                    0 0 30px rgba(255, 157, 0, 0.3);
            }
        }

  
        

        .container {
            animation: containerFadeIn 1s ease-out 0.5s forwards;
            opacity: 0;
        }

        @keyframes containerFadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        </style>
@endsection

@section('content')

<div class="home">
    
    <div class="background-layer background-person"></div>
    <div class="background-layer background-left"></div>
    <div class="background-layer background-right"></div>

    
    <div class="container" style="position: relative; z-index: 10;">
        <div class="d-flex justify-content-start align-items-center h-100" style="margin-top: 15%;">
            <div style="margin-left: 2rem;">
                <div class="text-content" style="font-size: 10rem; margin-bottom: 0; z-index: 1 !important; color: #2c3e50;">
                    Content de
                </div>
                <div class="text-content deuxiemme text-center" style="font-size: 10rem; margin-bottom: 1rem; color: #2c3e50;">
                    te revoir
                </div>
                <div class="name px-4 py-3 d-inline-block" style="font-size: 2rem; z-index: 50 !important; cursor: pointer;">
                    <span class="name-text">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
