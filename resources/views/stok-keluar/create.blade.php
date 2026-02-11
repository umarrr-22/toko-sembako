@extends('layouts.app')

@section('title', 'Tambah Stok Keluar')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h3 class="text-blue-800 font-weight-bold">
                <i class="fas fa-plus-circle mr-2"></i>
                Tambah Stok Keluar
            </h3>
            <p class="text-muted">Catat stok keluar barang</p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('stok-keluar.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="barang_id" class="font-weight-bold">Barang</label>
                            <select name="barang_id" id="barang_id" 
                                    class="form-control @error('barang_id') is-invalid @enderror" required>
                                <option value="">Pilih Barang</option>
                                @foreach($barang as $item)
                                <option value="{{ $item->id }}" {{ old('barang_id') == $item->id ? 'selected' : '' }} data-stok="{{ $item->stok }}">
                                    {{ $item->nama_barang }} (Stok: {{ number_format($item->stok) }})
                                </option>
                                @endforeach
                            </select>
                            @error('barang_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <small id="stok-info" class="text-xs text-muted">Stok tersedia: <span id="stok-tersedia">0</span></small>
                        </div>
                        
                        <div class="form-group">
                            <label for="jumlah" class="font-weight-bold">Jumlah</label>
                            <input type="number" name="jumlah" id="jumlah" 
                                   class="form-control @error('jumlah') is-invalid @enderror" 
                                   value="{{ old('jumlah') }}" min="1" required>
                            @error('jumlah')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tanggal_keluar" class="font-weight-bold">Tanggal Keluar</label>
                            <input type="date" name="tanggal_keluar" id="tanggal_keluar" 
                                   class="form-control @error('tanggal_keluar') is-invalid @enderror" 
                                   value="{{ old('tanggal_keluar', date('Y-m-d')) }}" required>
                            @error('tanggal_keluar')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="keterangan" class="font-weight-bold">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" rows="3"
                                      class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="form-group mt-4 border-top pt-3">
                    <a href="{{ route('stok-keluar.index') }}" class="btn btn-secondary">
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
    document.addEventListener('DOMContentLoaded', function() {
        // Set tanggal default ke hari ini
        document.getElementById('tanggal_keluar').valueAsDate = new Date();
        
        // Update stok info saat barang dipilih
        const barangSelect = document.getElementById('barang_id');
        const stokInfo = document.getElementById('stok-info');
        const stokTersedia = document.getElementById('stok-tersedia');
        const jumlahInput = document.getElementById('jumlah');
        
        barangSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const stok = selectedOption.getAttribute('data-stok') || 0;
            stokTersedia.textContent = stok;
            
            if (stok > 0) {
                stokInfo.className = 'text-xs text-success';
            } else {
                stokInfo.className = 'text-xs text-danger';
            }
        });
        
        // Validasi jumlah tidak melebihi stok
        jumlahInput.addEventListener('change', function() {
            const stok = parseInt(stokTersedia.textContent);
            const jumlah = parseInt(this.value);
            
            if (jumlah > stok) {
                alert('Jumlah melebihi stok tersedia!');
                this.value = stok;
            }
        });
    });
</script>
@endsection