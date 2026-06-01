@extends('layouts.admin')

@section('title', 'Dashboard Admin - AutoCare')
@section('page-title', 'Dashboard Overview')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 rounded-4 overflow-hidden position-relative" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); box-shadow: 0 10px 30px rgba(30, 58, 138, 0.2);">
                <div class="position-absolute top-0 end-0 opacity-10" style="transform: translate(10%, -20%); pointer-events: none;">
                    <i class="bi bi-gear-wide-connected" style="font-size: 15rem; color: #fff;"></i>
                </div>
                
                <div class="card-body p-sm-5 p-4 position-relative z-1 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 text-white-50 small fw-medium mb-3 border border-white border-opacity-10">
                            <i class="bi bi-calendar3"></i> <span id="currentDate">{{ now()->translatedFormat('l, d F Y') }}</span>
                            <span class="mx-1">|</span>
                            <i class="bi bi-clock"></i> <span id="currentTime">00:00:00</span>
                        </div>
                        <h3 class="fw-black text-white mb-2" style="letter-spacing: -0.5px;">Selamat datang kembali, {{ auth()->user()->name ?? 'Administrator' }}! 👋</h3>
                        <p class="text-white-50 mb-0">Pantau performa bengkel, kelola transaksi, dan pantau antrean hari ini.</p>
                    </div>
                    <div class="d-none d-lg-block">
                        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary shadow-sm hover-scale">
                            <i class="bi bi-play-circle-fill me-1"></i> Proses Antrean
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 stat-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center icon-box" style="width: 54px; height: 54px;">
                            <i class="bi bi-people-fill fs-4"></i>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill"><i class="bi bi-graph-up-arrow me-1"></i> Aktif</span>
                    </div>
                    <h2 class="fw-black text-dark mb-1">{{ $totalPelanggan ?? 0 }}</h2>
                    <span class="text-secondary small fw-medium text-uppercase tracking-wider">Total Pelanggan</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 stat-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center icon-box" style="width: 54px; height: 54px;">
                            <i class="bi bi-car-front-fill fs-4"></i>
                        </div>
                    </div>
                    <h2 class="fw-black text-dark mb-1">{{ $totalKendaraan ?? 0 }}</h2>
                    <span class="text-secondary small fw-medium text-uppercase tracking-wider">Kendaraan Terdaftar</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 stat-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center icon-box" style="width: 54px; height: 54px;">
                            <i class="bi bi-tools fs-4"></i>
                        </div>
                    </div>
                    <h2 class="fw-black text-dark mb-1">{{ $totalLayanan ?? 0 }}</h2>
                    <span class="text-secondary small fw-medium text-uppercase tracking-wider">Jenis Layanan</span>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 stat-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center icon-box" style="width: 54px; height: 54px;">
                            <i class="bi bi-receipt-cutoff fs-4"></i>
                        </div>
                    </div>
                    <h2 class="fw-black text-dark mb-1">{{ $totalTransaksi ?? 0 }}</h2>
                    <span class="text-secondary small fw-medium text-uppercase tracking-wider">Total Transaksi</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-bar-chart-line text-primary"></i> Statistik Transaksi (Bulan Ini)
                    </h6>
                </div>
                <div class="card-body px-4 pb-4 pt-3">
                    <div style="height: 300px; width: 100%;">
                        <canvas id="transaksiChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                    <h6 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-lightning-charge text-warning"></i> Aksi Cepat
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex flex-column gap-3">
                        <a href="{{ route('admin.master-layanan.index') }}" class="text-decoration-none">
                            <div class="p-3 rounded-4 border bg-light hover-primary transition-all d-flex align-items-center gap-3">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                    <i class="bi bi-plus-circle text-primary fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark">Tambah Layanan</h6>
                                    <span class="small text-muted">Kelola master harga jasa</span>
                                </div>
                            </div>
                        </a>
                        
                        <a href="{{ route('admin.pelanggan.index') }}" class="text-decoration-none">
                            <div class="p-3 rounded-4 border bg-light hover-primary transition-all d-flex align-items-center gap-3">
                                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                    <i class="bi bi-search text-success fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark">Cari Pelanggan</h6>
                                    <span class="small text-muted">Lihat data & histori</span>
                                </div>
                            </div>
                        </a>

                        <div class="mt-2 p-3 rounded-4 bg-dark text-white shadow-sm position-relative overflow-hidden">
                            <div class="position-absolute top-0 end-0 opacity-10 pt-2 pe-2">
                                <i class="bi bi-headset" style="font-size: 4rem;"></i>
                            </div>
                            <h6 class="fw-bold position-relative z-1 mb-1">Butuh Bantuan?</h6>
                            <p class="small text-white-50 position-relative z-1 mb-0">Hubungi tim support IT jika sistem mengalami kendala.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                <i class="bi bi-clock-history text-primary"></i> 5 Transaksi Selesai Terbaru
            </h5>
            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-light border text-primary rounded-pill px-3 fw-medium hover-scale">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        
        <div class="card-body px-4 pb-4 pt-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #f8fafc;">
                        <tr>
                            <th class="text-uppercase text-secondary small fw-bold py-3 px-3 rounded-start" width="5%">No</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3">Tanggal</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3">Plat Nomor</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3">Pelanggan</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3 text-end rounded-end px-3">Total Biaya</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($transaksiTerbaru as $t)
                            <tr>
                                <td class="px-3 text-secondary">{{ $loop->iteration }}</td>
                                <td class="text-dark fw-medium">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                            <i class="bi bi-calendar-check text-success"></i>
                                        </div>
                                        {{ $t->tanggal->format('d M Y') }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-dark border border-secondary text-white px-2 py-1 rounded-2 shadow-sm" style="font-size: 0.8rem; letter-spacing: 1px;">
                                        {{ $t->kendaraan->plat_nomor }}
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark">{{ $t->kendaraan->user?->name ?? 'Non-Member' }}</span>
                                </td>
                                <td class="text-end px-3">
                                    <span class="fw-bold text-primary bg-primary bg-opacity-10 px-3 py-2 rounded-pill small">
                                        Rp {{ number_format($t->total_biaya, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted d-flex flex-column align-items-center">
                                        <i class="bi bi-inbox fs-2 text-light mb-2" style="color: #cbd5e1 !important;"></i>
                                        <span class="fw-medium">Belum ada transaksi</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    /* Animasi Card */
    .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important;
    }
    .stat-card:hover .icon-box {
        transform: scale(1.1) rotate(5deg);
        transition: transform 0.3s ease;
    }
    
    /* Efek Hover Umum */
    .hover-scale { transition: transform 0.2s; }
    .hover-scale:hover { transform: scale(1.05); }
    
    .hover-primary:hover {
        background-color: #e0f2fe !important;
        border-color: #bae6fd !important;
    }
    .tracking-wider { letter-spacing: 0.05em; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- 1. SCRIPT LIVE CLOCK ---
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            document.getElementById('currentTime').textContent = timeString;
        }
        setInterval(updateTime, 1000);
        updateTime();

        // --- 2. SCRIPT CHART.JS (Grafik Interaktif) ---
        const ctx = document.getElementById('transaksiChart').getContext('2d');
        
        // Buat gradient untuk garis chart agar terlihat modern
        let gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.4)'); // Biru transparan atas
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0.0)'); // Transparan bawah

        new Chart(ctx, {
            type: 'line', // Tipe grafik garis
            data: {
                // Label sumbu X (Contoh 7 hari terakhir)
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Ming'],
                datasets: [{
                    label: 'Jumlah Transaksi',
                    // Data dummy, kamu bisa ganti dengan data dinamis dari Controller nantinya
                    data: [12, 19, 15, 25, 22, 30, 28], 
                    borderColor: '#3b82f6',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#3b82f6',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4 // Membuat garis melengkung (smooth)
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false } // Sembunyikan legenda
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], color: '#e2e8f0' },
                        border: { display: false }
                    },
                    x: {
                        grid: { display: false },
                        border: { display: false }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
            }
        });
    });
</script>
@endsection