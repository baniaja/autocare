@extends('layouts.user')

@section('title', 'Kendaraan Saya - AutoCare')

@section('content')
    <div class="d-flex justify-content-between align-items-end mb-4">
        <h2 class="page-title mb-0">Kendaraan Saya</h2>
        <a href="{{ route('user.kendaraan.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm d-flex align-items-center gap-2">
            <i class="bi bi-plus-circle-fill"></i> Tambah Kendaraan
        </a>
    </div>

    <div class="row g-4">
        @forelse($kendaraans as $k)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="bi bi-car-front-fill fs-3"></i>
                            </div>
                            <span class="badge bg-dark border border-secondary text-white px-3 py-2 rounded-3 shadow-sm" style="font-size: 0.9rem; letter-spacing: 1px;">
                                {{ $k->plat_nomor }}
                            </span>
                        </div>
                        
                        <h4 class="fw-bold text-dark mb-1">{{ $k->merek }}</h4>
                        <p class="text-muted mb-4">{{ $k->tipe }}</p>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <span class="text-secondary small fw-medium">
                                <i class="bi bi-wrench-adjustable me-1 text-primary"></i>
                                {{ $k->transaksis_count ?? ($k->transaksis ? $k->transaksis->count() : 0) }}x Servis
                            </span>
                            <div class="d-flex gap-2">
                                <a href="{{ route('user.kendaraan.edit', $k) }}" class="btn btn-sm btn-light text-primary rounded-3 border px-2 py-1" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('user.kendaraan.destroy', $k) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger rounded-3 border px-2 py-1" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm border-dashed">
                    <div class="card-body text-center py-5 my-3">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-car-front text-muted fs-1"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Belum Ada Kendaraan Terdaftar</h5>
                        <p class="text-muted mb-3">Tambahkan kendaraan Anda untuk mulai booking servis.</p>
                        <a href="{{ route('user.kendaraan.create') }}" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Kendaraan
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection