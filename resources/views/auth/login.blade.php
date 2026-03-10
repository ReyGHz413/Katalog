@extends('layouts.app')

@section('content')
<style>
    /* Mengatur agar card berada di tengah layar secara vertikal */
    .login-wrapper {
        min-height: 70vh;
        display: flex;
        align-items: center;
    }

    .login-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .login-header {
        background: linear-gradient(135deg, rgb(55, 53, 62) 0%, rgb(68, 68, 78) 100%);
        padding: 40px 20px;
        color: white;
        text-align: center;
    }

    .login-header i {
        font-size: 3rem;
        margin-bottom: 10px;
        opacity: 0.9;
    }

    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: rgb(68, 68, 78);
        box-shadow: 0 0 0 0.25rem rgba(55, 53, 62, 0.15);
        outline: 0;
    }

    .btn-login {
        background: linear-gradient(135deg, rgb(55, 53, 62) 0%, rgb(68, 68, 78) 100%);
        border: none;
        color: white;
        font-weight: 600;
        border-radius: 10px;
        padding: 12px;
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        opacity: 0.9;
        color: white;
    }

    .input-group-text {
        background-color: #f8f9fa;
        border-radius: 10px 0 0 10px;
        border-right: none;
        color: #6c757d;
    }

    .input-with-icon {
        border-radius: 0 10px 10px 0 !important;
    }

    .register-link {
        color: rgb(55, 53, 62);
        font-weight: 600;
        text-decoration: none;
    }

    .register-link:hover {
        text-decoration: underline;
    }
</style>

<div class="login-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card shadow-lg">
                    <div class="login-header">
                        <i class="bi bi-shield-lock-fill"></i>
                        <h3 class="fw-bold mb-0">Login Katalog</h3>
                        <p class="small opacity-75 mt-2">PT Indonesia Solusindo</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        @if(session('success'))
                            <div class="alert alert-success border-0 small mb-4" style="border-radius: 10px;">
                                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger border-0 small mb-4" style="border-radius: 10px;">
                                <i class="bi bi-exclamation-triangle me-2"></i> {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="username" class="form-control input-with-icon" placeholder="Username Anda" required autofocus>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-key"></i></span>
                                    <input type="password" name="password" class="form-control input-with-icon" placeholder="******" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-login w-100 mb-3 shadow-sm">
                                Masuk ke Panel <i class="bi bi-arrow-right-short"></i>
                            </button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="small text-muted mb-0">Belum punya akun?</p>
                            <a href="{{ route('register') }}" class="register-link small">Daftar Akun Baru</a>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="/" class="text-muted small text-decoration-none opacity-50">
                        <i class="bi bi-house-door"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection