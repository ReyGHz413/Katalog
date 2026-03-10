@extends('layouts.app')

@section('content')
<style>
    /* Hero Section / Header */
    .dashboard-header {
        background: linear-gradient(135deg, rgb(55, 53, 62) 0%, rgb(68, 68, 78) 100%);
        color: white;
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    /* Product Card Styling */
    .product-card {
        border-radius: 18px;
        border: none;
        transition: all 0.3s ease;
        overflow: hidden;
        background: white;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.12) !important;
    }

    .image-container {
        position: relative;
        overflow: hidden;
    }

    .product-img {
        height: 250px;
        width: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-card:hover .product-img {
        transform: scale(1.1);
    }

    /* Badge & Overlay */
    .product-overlay {
        position: absolute;
        top: 15px;
        right: 15px;
    }

    /* Button Styling */
    .btn-custom-primary {
        background: rgb(55, 53, 62);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 8px 20px;
        font-weight: 500;
        transition: 0.3s;
    }

    .btn-custom-primary:hover {
        background: rgb(68, 68, 78);
        color: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .btn-add {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 10px 20px;
    }

    .btn-add:hover {
        background: white;
        color: rgb(55, 53, 62);
    }
</style>

<div class="container py-4">
    <div class="dashboard-header d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start">
        <div>
            <h2 class="fw-bold mb-1 text-white">Katalog Produk</h2>
            <p class="mb-0 opacity-75">Halo, <strong>{{ Auth::user()->namaLengkap }}</strong>! Jelajahi koleksi produk kami.</p>
        </div>
        
        <div class="d-flex align-items-center gap-3 mt-3 mt-md-0">
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('foto.create') }}" class="btn btn-add shadow-sm">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Produk
                </a>
            @endif

            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-light shadow-sm text-danger fw-bold" style="border-radius: 12px;">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="row">
        @foreach($fotos as $foto)
            <div class="col-sm-6 col-lg-4 mb-4">
                <div class="card product-card h-100 shadow-sm">
                    <div class="image-container">
                        <a href="{{ route('foto.detail', $foto->fotoID) }}">
                            <img src="{{ asset('storage/' . $foto->lokasiFile) }}" 
                                 class="product-img" 
                                 alt="{{ $foto->judulFoto }}">
                        </a>
                        <div class="product-overlay">
                            <span class="badge bg-white text-dark shadow-sm px-3 py-2" style="border-radius: 30px; opacity: 0.9;">
                                <i class="bi bi-calendar3 me-1"></i> {{ date('d/m/y', strtotime($foto->tanggalUnggah)) }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        <h5 class="card-title fw-bold text-dark mb-2">{{ $foto->judulFoto }}</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            {{ Str::limit($foto->deskripsiFoto, 85) }}
                        </p>
                        
                        <div class="mt-3">
                            <a href="{{ route('foto.detail', $foto->fotoID) }}" class="btn btn-custom-primary w-100 mb-2">
                                <i class="bi bi-eye me-2"></i>Lihat Detail
                            </a>

                            @if(Auth::user()->role === 'admin')
                                <div class="btn-group w-100 gap-2">
                                    <a href="{{ route('foto.edit', $foto->fotoID) }}" class="btn btn-sm btn-outline-warning" style="border-radius: 8px;">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('foto.destroy', $foto->fotoID) }}" method="POST" class="flex-grow-1">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger w-100" style="border-radius: 8px;" onclick="return confirm('Hapus produk ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($fotos->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-box-seam text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
            <h5 class="text-muted mt-3">Belum ada produk untuk ditampilkan.</h5>
        </div>
    @endif
</div>
@endsection