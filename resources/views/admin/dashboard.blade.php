@extends('layouts.app')

@section('content')
<style>
    /* Card Styling */
    .glass-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    /* Header Styling */
    .admin-header-box {
        background: linear-gradient(135deg, rgb(55, 53, 62) 0%, rgb(68, 68, 78) 100%);
        padding: 30px;
        border-radius: 20px;
        color: white;
        margin-bottom: 30px;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    /* Table Customization */
    .table thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        font-weight: 700;
        color: #6c757d;
        padding: 15px;
    }

    .table tbody td {
        padding: 15px;
        vertical-align: middle;
    }

    /* Image Styling */
    .img-hover-zoom {
        border-radius: 12px;
        transition: transform 0.3s ease;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .img-hover-zoom:hover {
        transform: scale(1.1);
    }

    /* Button Styling */
    .btn-custom-add {
        background: white;
        color: rgb(55, 53, 62);
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-custom-add:hover {
        background: #e9ecef;
        transform: translateY(-2px);
    }

    .badge-comment {
        background-color: rgba(55, 53, 62, 0.1);
        color: rgb(55, 53, 62);
        border: 1px solid rgba(55, 53, 62, 0.2);
    }
</style>

<div class="container pb-5">
    <div class="admin-header-box d-flex flex-column flex-md-row justify-content-between align-items-center">
        <div class="text-center text-md-start mb-3 mb-md-0">
            <h2 class="fw-bold mb-1">Panel Kendali Katalog</h2>
            <p class="mb-0 opacity-75">Selamat bekerja, <strong>{{ Auth::user()->namaLengkap }}</strong>. Anda memiliki akses penuh.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('foto.create') }}" class="btn btn-custom-add px-4 py-2 shadow-sm">
                <i class="bi bi-plus-circle-fill me-2"></i> Tambah Produk
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light border-0 opacity-75">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert" style="border-radius: 15px;">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card glass-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Produk</th>
                            <th>Judul & Deskripsi</th>
                            <th>Komentar</th>
                            <th>Tgl Unggah</th>
                            <th class="text-center pe-4">Manajemen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fotos as $foto)
                        <tr>
                            <td class="ps-4">
                                <img src="{{ asset('storage/' . $foto->lokasiFile) }}" width="65" height="65" class="img-hover-zoom" style="object-fit: cover;">
                            </td>
                            <td>
                                <div class="fw-bold text-dark mb-1">{{ $foto->judulFoto }}</div>
                                <div class="text-muted small">{{ Str::limit($foto->deskripsiFoto, 45) }}</div>
                            </td>
                            <td>
                                <span class="badge badge-comment rounded-pill px-3 py-2">
                                    <i class="bi bi-chat-dots-fill me-1"></i> {{ $foto->komentarfoto->count() }} Komentar
                                </span>
                            </td>
                            <td>
                                <span class="text-secondary small">{{ date('d M Y', strtotime($foto->tanggalUnggah)) }}</span>
                            </td>
                            <td class="text-center pe-4">
                                <div class="btn-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                                    <a href="{{ route('foto.detail', $foto->fotoID) }}" class="btn btn-sm btn-light border-end" title="Detail">
                                        <i class="bi bi-eye-fill text-primary"></i>
                                    </a>
                                    <a href="{{ route('foto.edit', $foto->fotoID) }}" class="btn btn-sm btn-light border-end" title="Edit">
                                        <i class="bi bi-pencil-square text-warning"></i>
                                    </a>
                                    <form action="{{ route('foto.destroy', $foto->fotoID) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light" onclick="return confirm('Hapus produk ini?')" title="Hapus">
                                            <i class="bi bi-trash3-fill text-danger"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($fotos->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted display-1"></i>
                    <p class="text-muted mt-3">Belum ada data produk yang tersedia.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection