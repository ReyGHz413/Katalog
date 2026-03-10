@extends('layouts.app')

@section('content')
<style>
    .register-wrapper {
        min-height: 80vh;
        display: flex;
        align-items: center;
        padding: 40px 0;
    }

    .register-card {
        background: white;
        border-radius: 25px;
        border: none;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .register-sidebar {
        background: linear-gradient(135deg, rgb(55, 53, 62) 0%, rgb(68, 68, 78) 100%);
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 40px;
        text-align: center;
    }

    .register-sidebar i {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.9;
    }

    .form-control {
        border-radius: 12px;
        padding: 10px 15px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .form-control:focus {
        border-color: rgb(68, 68, 78);
        box-shadow: 0 0 0 0.25rem rgba(55, 53, 62, 0.1);
        outline: 0;
    }

    .label-custom {
        font-weight: 600;
        color: #555;
        font-size: 0.85rem;
        margin-bottom: 5px;
    }

    .btn-register {
        background: linear-gradient(135deg, rgb(55, 53, 62) 0%, rgb(68, 68, 78) 100%);
        border: none;
        color: white;
        font-weight: 600;
        border-radius: 12px;
        padding: 12px;
        transition: all 0.3s ease;
        margin-top: 10px;
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        color: white;
        opacity: 0.9;
    }

    .login-link {
        color: rgb(55, 53, 62);
        font-weight: 700;
        text-decoration: none;
    }

    .login-link:hover {
        text-decoration: underline;
    }
</style>

<div class="register-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <div class="card register-card">
                    <div class="row g-0">
                        <div class="col-md-5 register-sidebar d-none d-md-flex">
                            <i class="bi bi-person-plus-fill"></i>
                            <h3 class="fw-bold">Gabung Sekarang</h3>
                            <p class="opacity-75 small">Buat akun untuk mulai mengelola katalog produk Anda di PT Indonesia Solusindo.</p>
                            <div class="mt-4 pt-4 border-top border-secondary w-100 opacity-50 small">
                                © 2026 Katalog System
                            </div>
                        </div>

                        <div class="col-md-7 p-4 p-lg-5">
                            <h4 class="fw-bold text-dark mb-4">Daftar Akun Baru</h4>
                            
                            @if($errors->any())
                                <div class="alert alert-danger border-0 small mb-4" style="border-radius: 12px;">
                                    <i class="bi bi-exclamation-circle me-2"></i> {{ $errors->first() }}
                                </div>
                            @endif

                            <form action="{{ route('register') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="label-custom">Username</label>
                                        <input type="text" name="username" class="form-control" placeholder="user123" required value="{{ old('username') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="label-custom">Email</label>
                                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required value="{{ old('email') }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="label-custom">Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                                </div>

                                <div class="mb-3">
                                    <label class="label-custom">Nama Lengkap</label>
                                    <input type="text" name="namaLengkap" class="form-control" placeholder="Nama sesuai identitas" required value="{{ old('namaLengkap') }}">
                                </div>

                                <div class="mb-4">
                                    <label class="label-custom">Alamat</label>
                                    <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap saat ini" required>{{ old('alamat') }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-register w-100">
                                    Daftar Sekarang <i class="bi bi-arrow-right-short"></i>
                                </button>
                            </form>

                            <div class="text-center mt-4">
                                <p class="small text-muted mb-0">Sudah punya akun? 
                                    <a href="{{ route('login') }}" class="login-link">Login di sini</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection