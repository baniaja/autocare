@extends('layouts.admin')

@section('title', 'Tambah Layanan - AutoCare')
@section('page-title', 'Tambah Layanan')

@section('content')
    <div class="row">
        <div class="col-12 col-xl-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
                    <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-plus-circle text-primary"></i> Form Tambah Layanan
                    </h5>
                    <p class="text-muted small mt-1 mb-0">Masukkan detail jasa servis dan harga yang berlaku di bengkel.</p>
                </div>
                <div class="card-body px-4 pb-4">
                    <form action="{{ route('admin.master-layanan.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="nama_layanan" class="form-label fw-semibold text-secondary small">NAMA LAYANAN</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0 text-muted">
                                    <i class="bi bi-tools"></i>
                                </span>
                                <input type="text" class="form-control border-start-0 bg-light @error('nama_layanan') is-invalid @enderror" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan') }}" placeholder="Contoh: Ganti Oli Mesin" required autofocus>
                            </div>
                            @error('nama_layanan')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="harga" class="form-label fw-semibold text-secondary small">HARGA LAYANAN</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0 fw-bold text-muted">Rp</span>
                                <input type="number" class="form-control border-start-0 bg-light @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga') }}" placeholder="150000" required min="0">
                            </div>
                            @error('harga')
                                <div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4 text-light">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.master-layanan.index') }}" class="btn btn-light border px-4 rounded-3">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 rounded-3 shadow-sm d-flex align-items-center gap-2">
                                <i class="bi bi-check2"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection