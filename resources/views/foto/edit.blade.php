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

    /* Header Form dengan Gradasi Sesuai Request */
    .form-header {
        background: linear-gradient(135deg, rgb(55, 53, 62) 0%, rgb(68, 68, 78) 100%);
        padding: 35px;
        color: white;
    }

    /* Styling Input */
    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: rgb(68, 68, 78);
        box-shadow: 0 0 0 0.25rem rgba(55, 53, 62, 0.1);
    }

    /* Image Display Area */
    .current-photo-box {
        background: #f8f9fa;
        border-radius: 15px;
        padding: 15px;
        display: inline-block;
    }

    .img-edit-preview {
        border-radius: 12px;
        object-fit: cover;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .preview-new-label {
        color: #f59e0b; /* Amber color for edit hint */
        font-weight: 600;
        font-size: 0.85rem;
    }

    /* Buttons */
    .btn-update {
        background: linear-gradient(135deg, rgb(55, 53, 62) 0%, rgb(68, 68, 78) 100%);
        border: none;
        color: white;
        font-weight: 600;
        border-radius: 10px;
        padding: 12px 30px;
        transition: all 0.3s ease;
    }

    .btn-update:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        color: white;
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
                    <i class="bi bi-pencil-square mb-2" style="font-size: 2.5rem;"></i>
                    <h4 class="fw-bold mb-0">Edit Produk</h4>
                    <p class="mb-0 opacity-75 small">Memperbarui: <strong>{{ $foto->judulFoto }}</strong></p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('foto.update', $foto->fotoID) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="label-custom"><i class="bi bi-tag me-2"></i>Judul Produk / Nama Foto</label>
                            <input type="text" name="judulFoto" class="form-control @error('judulFoto') is-invalid @enderror" 
                                   value="{{ old('judulFoto', $foto->judulFoto) }}" required>
                            @error('judulFoto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="label-custom"><i class="bi bi-card-text me-2"></i>Deskripsi Produk</label>
                            <textarea name="deskripsiFoto" class="form-control @error('deskripsiFoto') is-invalid @enderror" 
                                      rows="4" required>{{ old('deskripsiFoto', $foto->deskripsiFoto) }}</textarea>
                            @error('deskripsiFoto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-5">
                            <div class="row align-items-center">
                                <div class="col-md-5 mb-4 mb-md-0">
                                    <label class="label-custom d-block mb-3">Foto Saat Ini</label>
                                    <div class="current-photo-box">
                                        <img src="{{ asset('storage/' . $foto->lokasiFile) }}" alt="Current Photo" 
                                             class="img-edit-preview" style="max-height: 180px; width: 100%;">
                                    </div>
                                </div>

                                <div class="col-md-7">
                                    <label class="label-custom text-primary"><i class="bi bi-upload me-2"></i>Ganti Foto Baru</label>
                                    <input type="file" name="image" id="imageEditInput" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                                    <div class="form-text mt-2 small">Biarkan kosong jika tidak ingin mengubah gambar.</div>
                                    
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <div class="mt-4 d-none" id="previewEditContainer">
                                        <div class="preview-new-label mb-2"><i class="bi bi-stars me-1"></i> Preview Foto Baru:</div>
                                        <img id="previewEdit" src="#" alt="New Preview" class="img-edit-preview" 
                                             style="max-height: 150px; border: 2px dashed #f59e0b; padding: 5px;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-md-row gap-3 pt-3 border-top">
                            <button type="submit" class="btn btn-update px-5 shadow-sm">
                                <i class="bi bi-check-circle-fill me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary px-5" style="border-radius: 10px; font-weight: 600;">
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
    imageEditInput.onchange = evt => {
        const [file] = imageEditInput.files
        if (file) {
            previewEdit.src = URL.createObjectURL(file)
            document.getElementById('previewEditContainer').classList.remove('d-none')
        }
    }
</script>
@endsection