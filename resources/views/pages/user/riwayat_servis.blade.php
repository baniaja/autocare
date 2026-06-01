@extends('layouts.user')

@section('title', 'Riwayat Servis - AutoCare')

@section('content')
    <div class="page-title">Riwayat Servis Kendaraan</div>

    @if(isset($kendaraan))
        <div class="mb-4">
            <a href="{{ route('user.riwayat-servis') }}" class="btn btn-white border shadow-sm rounded-pill px-3 fw-medium">
                <i class="bi bi-arrow-left me-1"></i> Kembali Pilih Kendaraan
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: linear-gradient(135deg, #1e3a5f 0%, #0f172a 100%);">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-white-50 small text-uppercase tracking-wider">Menampilkan riwayat untuk</span>
                    <h4 class="fw-bold text-white mb-0 mt-1">{{ $kendaraan->merek }} {{ $kendaraan->tipe }}</h4>
                </div>
                <span class="badge bg-white text-dark px-3 py-2 fs-6 rounded-3">{{ $kendaraan->plat_nomor }}</span>
            </div>
        </div>

        @forelse($kendaraan->transaksis as $t)
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-light border-bottom-0 p-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-calendar2-check"></i>
                        </div>
                        <div>
                            <span class="d-block text-muted small">Tanggal Servis</span>
                            <span class="fw-bold text-dark">{{ $t->tanggal->format('d M Y') }}</span>
                        </div>
                    </div>
                    <div class="text-end">
                        <span class="d-block text-muted small">Total Biaya</span>
                        <span class="fw-bold text-primary fs-5">Rp {{ number_format($t->total_biaya, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="card-body p-4 pt-3">
                    @if($t->kilometer_sekarang)
                        <div class="mb-3 d-inline-block bg-light rounded-pill px-3 py-1 border small text-muted fw-medium">
                            <i class="bi bi-speedometer2 me-1 text-dark"></i> Odometer: {{ number_format($t->kilometer_sekarang, 0, ',', '.') }} km
                        </div>
                    @endif
                    
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <thead class="border-bottom">
                                <tr>
                                    <th class="text-muted small py-2 px-0" width="5%">No</th>
                                    <th class="text-muted small py-2 px-0">Layanan/Jasa</th>
                                    <th class="text-muted small py-2 px-0 text-end">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($t->detailTransaksis as $d)
                                    <tr class="border-bottom border-light">
                                        <td class="py-3 px-0 text-muted">{{ $loop->iteration }}</td>
                                        <td class="py-3 px-0 fw-medium text-dark">{{ $d->layanan->nama_layanan }}</td>
                                        <td class="py-3 px-0 text-end text-dark">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-clipboard-x text-muted fs-1"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Belum Ada Riwayat</h5>
                    <p class="text-muted mb-0">Kendaraan ini belum memiliki riwayat servis di AutoCare.</p>
                </div>
            </div>
        @endforelse

    @else
        <p class="text-muted mb-4">Pilih kendaraan Anda untuk melihat detail histori perawatannya.</p>
        
        <div class="row g-4">
            @forelse($kendaraans as $k)
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('user.riwayat-servis.show', $k->id) }}" class="text-decoration-none">
                        <div class="card h-100 border-0 shadow-sm hover-elevate transition-all">
                            <div class="card-body p-4 text-center">
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                    <i class="bi bi-car-front-fill text-primary fs-2"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1">{{ $k->merek }} {{ $k->tipe }}</h5>
                                <span class="badge bg-dark border border-secondary px-3 py-1 mb-3">{{ $k->plat_nomor }}</span>
                                <div class="text-primary small fw-semibold">
                                    Lihat Riwayat <i class="bi bi-arrow-right ms-1"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm border-dashed">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-car-front text-muted fs-1 mb-3 d-block"></i>
                            <h5 class="fw-bold text-dark">Data Kosong</h5>
                            <p class="text-muted mb-0">Anda belum memiliki kendaraan terdaftar.</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
        <style>
            .hover-elevate:hover { transform: translateY(-5px); border-color: #3b82f6 !important; }
        </style>
    @endif
@endsection