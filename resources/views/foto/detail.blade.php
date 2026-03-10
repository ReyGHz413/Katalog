@extends('layouts.app')

@section('content')
<style>
    /* Detail Image Styling */
    .product-detail-container {
        border-radius: 25px;
        background: white;
        box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        overflow: hidden;
        border: none;
    }

    .image-section {
        background-color: #fcfcfc;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px;
        min-height: 500px;
    }

    .main-product-img {
        max-height: 550px;
        width: 100%;
        object-fit: contain;
        transition: transform 0.5s ease;
    }

    .main-product-img:hover {
        transform: scale(1.02);
    }

    /* Badge & Text Styling */
    .category-badge {
        background: linear-gradient(135deg, rgb(55, 53, 62) 0%, rgb(68, 68, 78) 100%);
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 0.75rem;
        letter-spacing: 1px;
        font-weight: 600;
        text-transform: uppercase;
    }

    /* Comments Section Customization */
    .comments-wrapper {
        background-color: #fff;
        display: flex;
        flex-column: column;
        height: 100%;
    }

    .comments-scroll-area {
        max-height: 400px;
        overflow-y: auto;
        padding-right: 10px;
    }

    .comment-bubble-admin {
        background-color: rgba(55, 53, 62, 0.05);
        border-left: 4px solid rgb(55, 53, 62);
        border-radius: 0 12px 12px 0;
    }

    .comment-bubble-user {
        background-color: #f8f9fa;
        border-left: 4px solid #dee2e6;
        border-radius: 0 12px 12px 0;
    }

    /* Form Styling */
    .input-comment {
        border-radius: 12px 0 0 12px !important;
        border: 1px solid #eee;
        padding: 12px 20px;
        resize: none;
    }

    .btn-send-comment {
        background: rgb(55, 53, 62);
        color: white;
        border: none;
        border-radius: 0 12px 12px 0 !important;
        padding: 0 20px;
        transition: all 0.3s;
    }

    .btn-send-comment:hover {
        background: rgb(68, 68, 78);
        color: white;
    }

    /* Scrollbar */
    .comments-scroll-area::-webkit-scrollbar { width: 4px; }
    .comments-scroll-area::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }
</style>

<div class="container py-4">
    <div class="mb-4">
        <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" 
           class="btn btn-light shadow-sm px-4 py-2" style="border-radius: 10px;">
            <i class="bi bi-arrow-left me-2 text-dark"></i> Kembali ke Katalog
        </a>
    </div>

    <div class="card product-detail-container">
        <div class="row g-0">
            <div class="col-lg-7 image-section border-end">
                <img src="{{ asset('storage/' . $foto->lokasiFile) }}" 
                     class="main-product-img rounded" 
                     alt="{{ $foto->judulFoto }}">
            </div>

            <div class="col-lg-5 d-flex flex-column">
                <div class="card-body p-4 p-xl-5 flex-grow-1">
                    
                    <span class="badge category-badge mb-3 shadow-sm">Detail Produk</span>
                    <h2 class="fw-bold text-dark mb-1">{{ $foto->judulFoto }}</h2>
                    <p class="text-muted small mb-4">
                        <i class="bi bi-person me-1"></i> {{ $foto->user->username }} 
                        <span class="mx-2">•</span> 
                        <i class="bi bi-clock me-1"></i> {{ date('d M Y', strtotime($foto->tanggalUnggah)) }}
                    </p>

                    <h6 class="fw-bold text-uppercase small text-secondary" style="letter-spacing: 1px;">Deskripsi</h6>
                    <p class="text-secondary" style="line-height: 1.6; text-align: justify;">
                        {{ $foto->deskripsiFoto }}
                    </p>

                    <hr class="my-4 opacity-50">

                    <div class="d-flex align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Diskusi ({{ $foto->komentarfoto->count() }})</h6>
                    </div>

                    <div class="comments-scroll-area mb-3">
                        @forelse($foto->komentarfoto as $komentar)
                            <div class="mb-3 p-3 {{ $komentar->user->role === 'admin' ? 'comment-bubble-admin' : 'comment-bubble-user' }}">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold small text-dark">
                                        {{ $komentar->user->username }}
                                        @if($komentar->user->role === 'admin') 
                                            <i class="bi bi-patch-check-fill text-primary ms-1" title="Official Admin"></i>
                                        @endif
                                    </span>
                                    <small class="text-muted" style="font-size: 0.7rem;">{{ $komentar->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-0 text-dark opacity-75" style="font-size: 0.9rem;">{{ $komentar->isiKomentar }}</p>
                                
                                @if(Auth::id() === $komentar->userID || Auth::user()->role === 'admin')
                                    <form action="{{ route('komentar.destroy', $komentar->komentarID) }}" method="POST" class="mt-2 text-end">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm p-0 text-danger opacity-75 small" onclick="return confirm('Hapus komentar?')">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-chat-dots fs-3 opacity-25"></i>
                                <p class="small mt-2 italic">Belum ada diskusi.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="card-footer bg-white p-4 border-top-0">
                    <form action="{{ route('komentar.store', $foto->fotoID) }}" method="POST">
                        @csrf
                        <div class="input-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                            <textarea name="isiKomentar" class="form-control input-comment" rows="1" placeholder="Tulis pesan..." required></textarea>
                            <button type="submit" class="btn btn-send-comment">
                                <i class="bi bi-send-fill"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection