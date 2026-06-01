@extends('layouts.user')

@section('title', 'Edit Kendaraan - AutoCare')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
                    <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-pencil-square text-warning"></i> Edit Kendaraan
                    </h5>
                    <p class="text-muted small mt-1 mb-0">Perbarui informasi kendaraan Anda.</p>
                </div>
                <div class="card-body px-4 pb-4">
                    <form action="{{ route('user.kendaraan.update', $kendaraan) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="plat_nomor" class="form-label fw-semibold text-secondary small">PLAT NOMOR</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-dark border-end-0 text-white fw-bold">ID</span>
                                <input type="text" class="form-control border-start-0 bg-light text-uppercase fw-bold @error('plat_nomor') is-invalid @enderror" id="plat_nomor" name="plat_nomor" value="{{ old('plat_nomor', $kendaraan->plat_nomor) }}" required style="letter-spacing: 1px;">
                            </div>
                            @error('plat_nomor')<div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="merek" class="form-label fw-semibold text-secondary small">MEREK KENDARAAN</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-tag"></i></span>
                                    <input type="text" class="form-control border-start-0 bg-light @error('merek') is-invalid @enderror" id="merek" name="merek" value="{{ old('merek', $kendaraan->merek) }}" required>
                                </div>
                                @error('merek')<div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <label for="tipe" class="form-label fw-semibold text-secondary small">TIPE/MODEL</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-car-front"></i></span>
                                    <input type="text" class="form-control border-start-0 bg-light @error('tipe') is-invalid @enderror" id="tipe" name="tipe" value="{{ old('tipe', $kendaraan->tipe) }}" required>
                                </div>
                                @error('tipe')<div class="text-danger small mt-1"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('user.kendaraan.index') }}" class="btn btn-light border px-4 rounded-3">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 rounded-3 shadow-sm d-flex align-items-center gap-2">
                                <i class="bi bi-cloud-check"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection