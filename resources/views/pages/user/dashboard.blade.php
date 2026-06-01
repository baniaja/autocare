@extends('layouts.user')

@section('title', 'Dasbor - AutoCare')

@section('content')
    <div class="page-title">Selamat Datang, {{ auth()->user()->name }}! 👋</div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm hover-scale" style="transition: transform 0.2s;">
                <div class="card-body p-4 d-flex align-items-center gap-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-4 d-flex align-items-center justify-content-center" style="width: 72px; height: 72px;">
                        <i class="bi bi-car-front-fill fs-1"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase tracking-wider mb-1">Kendaraan Terdaftar</div>
                        <div class="fs-1 fw-black text-dark lh-1" style="font-weight: 900;">{{ $totalKendaraan ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card h-100 border-0 shadow-sm hover-scale" style="transition: transform 0.2s;">
                <div class="card-body p-4 d-flex align-items-center gap-4">
                    <div class="bg-success bg-opacity-10 text-success rounded-4 d-flex align-items-center justify-content-center" style="width: 72px; height: 72px;">
                        <i class="bi bi-wrench-adjustable-circle-fill fs-1"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase tracking-wider mb-1">Total Riwayat Servis</div>
                        <div class="fs-1 fw-black text-dark lh-1" style="font-weight: 900;">{{ $totalServis ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                <i class="bi bi-activity text-primary fs-5"></i> Status Servis Aktif
            </h5>
            <a href="{{ route('user.booking.create') }}" class="btn btn-sm btn-primary rounded-pill px-3">
                <i class="bi bi-plus-circle me-1"></i> Booking Baru
            </a>
        </div>
        <div class="card-body px-4 pb-4 pt-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #f8fafc;">
                        <tr>
                            <th class="text-uppercase text-secondary small fw-bold py-3 px-3 rounded-start">Tanggal</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3">Kendaraan</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3">Layanan</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($servisAktif as $s)
                            <tr>
                                <td class="px-3 text-secondary fw-medium">{{ $s->tanggal->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-dark border border-secondary text-white px-2 py-1 rounded-2 shadow-sm" style="font-size: 0.8rem; letter-spacing: 1px;">
                                        {{ $s->kendaraan->plat_nomor }}
                                    </span>
                                    <div class="small text-muted mt-1">{{ $s->kendaraan->merek }} {{ $s->kendaraan->tipe }}</div>
                                </td>
                                <td>
                                    @foreach($s->detailTransaksis as $d)
                                        <div class="small">{{ $d->layanan->nama_layanan }}</div>
                                    @endforeach
                                </td>
                                <td class="text-center">
                                    @if($s->status == 'menunggu')
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu</span>
                                    @elseif($s->status == 'diproses')
                                        <span class="badge bg-info text-white px-3 py-2 rounded-pill">Diproses</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted d-flex flex-column align-items-center">
                                        <i class="bi bi-inbox fs-2 text-light mb-2" style="color: #cbd5e1 !important;"></i>
                                        <span class="fw-medium">Tidak ada servis aktif</span>
                                        <small class="mt-1">Booking servis baru untuk memulai.</small>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        .hover-scale:hover { transform: translateY(-3px); }
        .tracking-wider { letter-spacing: 0.05em; }
    </style>
@endsection