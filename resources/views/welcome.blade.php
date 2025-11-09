@extends('layouts.app')

@section('content')

    <style>
        @media(prefers-color-scheme: dark){ .bg-dots{background-image:url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(0,255,136,0.15)'/%3E%3C/svg%3E");}}@media(prefers-color-scheme: light){.bg-dots{background-image:url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(0,255,136,0.10)'/%3E%3C/svg%3E")}}
        
        body {
            background-color: #000;
            color: #fff;
        }
        
        .aurora-gradient {
            background: linear-gradient(135deg, rgba(0,255,136,0.2) 0%, rgba(0,0,0,0) 60%);
        }
        
        .aurora-border {
            border: 1px solid rgba(0,255,136,0.3);
            box-shadow: 0 0 15px rgba(0,255,136,0.2);
        }
        
        .aurora-text {
            color: #00ff88;
            text-shadow: 0 0 10px rgba(0,255,136,0.5);
        }
        
        .aurora-button {
            background: linear-gradient(90deg, rgba(0,255,136,0.2) 0%, rgba(0,255,136,0.1) 100%);
            border: 1px solid rgba(0,255,136,0.5);
            transition: all 0.3s ease;
        }
        
        .aurora-button:hover {
            background: linear-gradient(90deg, rgba(0,255,136,0.3) 0%, rgba(0,255,136,0.2) 100%);
            box-shadow: 0 0 15px rgba(0,255,136,0.4);
        }
        
        .feature-card {
            background: rgba(20,20,20,0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0,255,136,0.2);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,255,136,0.2);
            border-color: rgba(0,255,136,0.5);
        }
        
        .center-card {
            background: rgba(30,30,30,0.7);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(0,255,136,0.3);
            box-shadow: 0 0 30px rgba(0,255,136,0.15);
        }
        
        .auth-button {
            padding: 12px 30px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .login-button {
            background: transparent;
            border: 2px solid rgba(0,255,136,0.7);
            color: #00ff88;
        }
        
        .login-button:hover {
            background: rgba(0,255,136,0.1);
            box-shadow: 0 0 15px rgba(0,255,136,0.3);
        }
        
        .register-button {
            background: linear-gradient(90deg, rgba(0,255,136,0.3) 0%, rgba(0,255,136,0.2) 100%);
            border: 2px solid rgba(0,255,136,0.7);
            color: #fff;
        }
        
        .register-button:hover {
            background: linear-gradient(90deg, rgba(0,255,136,0.4) 0%, rgba(0,255,136,0.3) 100%);
            box-shadow: 0 0 15px rgba(0,255,136,0.4);
        }
        
        .calculator-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0,255,136,0.1);
            border-radius: 50%;
            border: 2px solid rgba(0,255,136,0.3);
        }
    </style>

    <div class="relative min-h-screen bg-black bg-center sm:flex sm:justify-center sm:items-center bg-dots selection:bg-green-500 selection:text-white">
        
        @if (Route::has('login'))
            <div class="p-6 text-right sm:fixed sm:top-0 sm:right-0 z-10">
                @auth
                    <a href="{{ route('home') }}" class="font-semibold text-gray-300 hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-green-500">Dashboard</a>
                @else
                    <!-- Login dan Register dipindahkan ke tengah -->
                @endauth
            </div>
        @endif

        <div class="p-6 mx-auto max-w-7xl lg:p-8">
            <div class="flex flex-col items-center justify-center">
                <div class="calculator-icon">
                    <svg class="w-16 h-16 aurora-text" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </div>
                
                <div class="mt-8 text-center">
                    <h1 class="text-5xl font-bold aurora-text">Keuangan Perusahaan</h1>
                    <p class="mt-4 text-xl text-gray-400 max-w-2xl">Lihat bagaimana peforma perusahaan dari melihat bagaimana laporan keuangan perusahaan</p>
                </div>
                
                @guest
                    <div class="mt-12 center-card p-8 rounded-2xl max-w-md w-full">
                        <div class="flex flex-col space-y-4">
                            <a href="{{ route('login') }}" class="auth-button login-button text-center">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="auth-button register-button text-center">Register</a>
                            @endif
                        </div>
                    </div>
                @endguest
                
                <div class="mt-16 w-full max-w-4xl">
                    <h2 class="text-3xl font-bold text-center aurora-text mb-10">Fitur Unggulan</h2>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                        <div class="p-6 rounded-lg feature-card">
                            <div class="flex items-center justify-center w-16 h-16 mx-auto rounded-full aurora-gradient">
                                <svg class="w-8 h-8 aurora-text" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-xl font-semibold text-center">Pencatatan Keuangan</h3>
                            <p class="mt-2 text-sm text-center text-gray-400">Catat semua pemasukan dan pengeluaran Anda dengan mudah</p>
                        </div>
                        
                        <div class="p-6 rounded-lg feature-card">
                            <div class="flex items-center justify-center w-16 h-16 mx-auto rounded-full aurora-gradient">
                                <svg class="w-8 h-8 aurora-text" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-xl font-semibold text-center">Analisis Keuangan</h3>
                            <p class="mt-2 text-sm text-center text-gray-400">Dapatkan insight mendalam tentang kondisi keuangan Anda</p>
                        </div>
                        
                        <div class="p-6 rounded-lg feature-card">
                            <div class="flex items-center justify-center w-16 h-16 mx-auto rounded-full aurora-gradient">
                                <svg class="w-8 h-8 aurora-text" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3 class="mt-4 text-xl font-semibold text-center">Perencanaan Keuangan</h3>
                            <p class="mt-2 text-sm text-center text-gray-400">Rencanakan masa depan keuangan Anda dengan strategi yang tepat</p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-16 w-full max-w-4xl">
                    <h2 class="text-3xl font-bold text-center aurora-text mb-10">Cara Kerja</h2>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
                        <div class="flex flex-col items-center">
                            <div class="flex items-center justify-center w-16 h-16 rounded-full aurora-gradient">
                                <span class="text-2xl font-bold aurora-text">1</span>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-center">Daftar Akun</h3>
                            <p class="mt-2 text-sm text-center text-gray-400">Buat akun Anda secara gratis</p>
                        </div>
                        
                        <div class="flex flex-col items-center">
                            <div class="flex items-center justify-center w-16 h-16 rounded-full aurora-gradient">
                                <span class="text-2xl font-bold aurora-text">2</span>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-center">Input Data</h3>
                            <p class="mt-2 text-sm text-center text-gray-400">Masukkan data keuangan Anda</p>
                        </div>
                        
                        <div class="flex flex-col items-center">
                            <div class="flex items-center justify-center w-16 h-16 rounded-full aurora-gradient">
                                <span class="text-2xl font-bold aurora-text">3</span>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-center">Analisis</h3>
                            <p class="mt-2 text-sm text-center text-gray-400">Lihat hasil analisis keuangan</p>
                        </div>
                        
                        <div class="flex flex-col items-center">
                            <div class="flex items-center justify-center w-16 h-16 rounded-full aurora-gradient">
                                <span class="text-2xl font-bold aurora-text">4</span>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-center">Rencanakan</h3>
                            <p class="mt-2 text-sm text-center text-gray-400">Buat rencana keuangan Anda</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="flex justify-center px-0 mt-16 sm:items-center sm:justify-between">
                <div class="text-sm text-center text-gray-400 sm:text-left">
                    <div class="flex items-center gap-4">
                        <a href="https://github.com/sponsors/taylorotwell" class="inline-flex items-center group hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-green-500">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" class="w-5 h-5 mr-1 -mt-px stroke-gray-400 group-hover:stroke-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                            Sponsor
                        </a>
                    </div>
                </div>
                <div class="ml-4 text-sm text-center text-gray-400 sm:text-right sm:ml-0">
                    Calculator Keuangan v1.0 &copy; {{ date('Y') }}
                </div>
            </div>
        </div>
    </div>
@endsection