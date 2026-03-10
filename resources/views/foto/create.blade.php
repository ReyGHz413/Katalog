@extends('layouts.app')

@section('content')
<style>
    /* Card Container Utama */
    .form-card {
        background: white;
        border-radius: 20px;
        border: none;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        overflow: hidden;
        margin-top: -40px; 
    }

    /* Header Form dengan Gradasi */
    .form-header {
        background: linear-gradient(135deg, rgb(55, 53, 62) 0%, rgb(68, 68, 78) 100%);
        padding: 30px;
        color: white;
    }

    /* Styling Input */
    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    /* PERBAIKAN DI SINI */
    .form-control:focus {
        border-color: rgb(68, 68, 78);
        box-shadow: 0 0 0 0.25rem rgba(55, 53, 62, 0.15); /* Menghapus margin-top dan memperbaiki rem */
        outline: 0;
    }

    /* Preview Image */
    #preview {
        border-radius: 15px;
        border: 2px dashed #ddd;
        padding: 5px;
        background: #f8f9fa;
        max-width: 100%;
        object-fit: cover;
    }

    /* Buttons */
    .btn-save {
        background: linear-gradient(135deg, rgb(55, 53, 62) 0%, rgb(68, 68, 78) 100%);
        border: none;
        color: white;
        font-weight: 600;
        border-radius: 10px;
        padding: 12px 30px;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        color: #fff;
        opacity: 0.9;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .btn-cancel {
        border-radius: 10px;
        padding: 12px 30px;
        font-weight: 600;
    }

    .label-custom {
        font-weight: 600;
        color: #444;
        margin-bottom: 8px;
    }
</style>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card form-card shadow-lg">
                <div class="form-header text-center">
                    <i class="bi bi-box-seam mb-2" style="font-size: 2.5rem;"></i>
                    <h4 class="fw-bold mb-0">Tambah Produk Baru</h4>
                    <p class="mb-0 opacity-75 small">Lengkapi detail di bawah untuk memperbarui katalog produk</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('foto.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="label-custom"><i class="bi bi-tag me-2"></i>Judul Produk / Nama Foto</label>
                            <input type="text" name="judulFoto" class="form-control @error('judulFoto') is-invalid @enderror" 
                                value="{{ old('judulFoto') }}" placeholder="Misal: Sony Alpha A7 III" required>
                            @error('judulFoto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="label-custom"><i class="bi bi-card-text me-2"></i>Deskripsi Produk</label>
                            <textarea name="deskripsiFoto" class="form-control @error('deskripsiFoto') is-invalid @enderror" 
                                rows="4" placeholder="Jelaskan detail produk, spesifikasi, atau keunggulannya..." required>{{ old('deskripsiFoto') }}</textarea>
                            @error('deskripsiFoto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <label class="label-custom"><i class="bi bi-image me-2"></i>Unggah Gambar</label>
                            <div class="input-group">
                                <input type="file" name="image" id="imageInput" class="form-control @error('image') is-invalid @enderror" 
                                    accept="image/*" required>
                            </div>
                            <div class="form-text mt-2 text-muted italic">
                                <i class="bi bi-info-circle me-1"></i> Format: JPG, PNG, JPEG. Ukuran maksimal 2MB.
                            </div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            <div class="mt-4 text-center d-none" id="previewContainer">
                                <p class="small text-muted mb-2">Pratinjau Gambar:</p>
                                <img id="preview" src="#" alt="Preview" class="img-thumbnail" style="max-height: 250px;">
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-md-row gap-3 pt-3 border-top">
                            <button type="submit" class="btn btn-save px-5 shadow-sm">
                                <i class="bi bi-cloud-arrow-up-fill me-2"></i>Simpan Produk
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-cancel">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    imageInput.onchange = evt => {
        const [file] = imageInput.files
        if (file) {
            preview.src = URL.createObjectURL(file)
            document.getElementById('previewContainer').classList.remove('d-none')
        }
    }
</script>
@endsection