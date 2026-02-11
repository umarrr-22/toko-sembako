@extends('layouts.app')

@section('title', 'Tambah Stok Masuk')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <h3 class="text-blue-800 font-weight-bold">
                <i class="fas fa-plus-circle mr-2"></i>
                Tambah Stok Masuk
            </h3>
            <p class="text-muted">Catat stok masuk barang</p>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('stok-masuk.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="barang_id" class="font-weight-bold">Barang</label>
                            <select name="barang_id" id="barang_id" 
                                    class="form-control @error('barang_id') is-invalid @enderror" required>
                                <option value="">Pilih Barang</option>
                                @foreach($barang as $item)
                                <option value="{{ $item->id }}" {{ old('barang_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_barang }} (Stok: {{ number_format($item->stok) }})
                                </option>
                                @endforeach
                            </select>
                            @error('barang_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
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
                            <label for="tanggal_masuk" class="font-weight-bold">Tanggal Masuk</label>
                            <input type="date" name="tanggal_masuk" id="tanggal_masuk" 
                                   class="form-control @error('tanggal_masuk') is-invalid @enderror" 
                                   value="{{ old('tanggal_masuk', date('Y-m-d')) }}" required>
                            @error('tanggal_masuk')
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
                    <a href="{{ route('stok-masuk.index') }}" class="btn btn-secondary">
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
@endsection