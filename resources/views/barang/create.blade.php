@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h3 class="text-blue-800 font-weight-bold">
                <i class="fas fa-plus-circle mr-2"></i>
                Tambah Barang
            </h3>
            <p class="text-muted">Tambahkan barang baru ke inventaris</p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="kelompok_barang_id" class="font-weight-bold">Kategori Barang</label>
                            <select name="kelompok_barang_id" id="kelompok_barang_id" 
                                    class="form-control @error('kelompok_barang_id') is-invalid @enderror" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($kelompokBarang as $kelompok)
                                <option value="{{ $kelompok->id }}" {{ old('kelompok_barang_id') == $kelompok->id ? 'selected' : '' }}>
                                    {{ $kelompok->nama_kelompok }}
                                </option>
                                @endforeach
                            </select>
                            @error('kelompok_barang_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="nama_barang" class="font-weight-bold">Nama Barang</label>
                            <input type="text" name="nama_barang" id="nama_barang" 
                                   class="form-control @error('nama_barang') is-invalid @enderror" 
                                   value="{{ old('nama_barang') }}" required>
                            @error('nama_barang')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="harga" class="font-weight-bold">Harga</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="number" name="harga" id="harga" 
                                       class="form-control @error('harga') is-invalid @enderror" 
                                       value="{{ old('harga') }}" min="0" required>
                                @error('harga')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="foto_barang" class="font-weight-bold">Foto Barang</label>
                            <div class="custom-file">
                                <input type="file" name="foto_barang" id="foto_barang" 
                                       class="custom-file-input @error('foto_barang') is-invalid @enderror"
                                       onchange="previewImage(this)">
                                <label class="custom-file-label" for="foto_barang">Pilih file...</label>
                                @error('foto_barang')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <small class="form-text text-muted">Format: JPG, PNG (maks. 2MB)</small>
                            
                            <div class="mt-3 text-center" id="imagePreviewContainer" style="display: none;">
                                <img id="imagePreview" src="#" alt="Preview" class="img-thumbnail" style="max-height: 200px;">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="deskripsi" class="font-weight-bold">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" rows="3"
                                      class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="form-group mt-4 border-top pt-3">
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary float-right">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const container = document.getElementById('imagePreviewContainer');
        const label = input.nextElementSibling;
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                container.style.display = 'block';
            }
            
            reader.readAsDataURL(input.files[0]);
            label.textContent = input.files[0].name;
        } else {
            preview.src = "#";
            container.style.display = 'none';
            label.textContent = 'Pilih file...';
        }
    }
    
    // Update custom file label
    document.querySelector('.custom-file-input').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : 'Pilih file...';
        e.target.nextElementSibling.textContent = fileName;
    });
</script>
@endsection