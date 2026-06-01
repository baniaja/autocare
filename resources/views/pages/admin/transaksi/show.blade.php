@extends('layouts.admin')

@section('title', 'Invoice - AutoCare')
@section('page-title', 'Detail Transaksi')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-white border shadow-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
        </a>
        <button onclick="window.print()" class="btn btn-primary shadow-sm rounded-pill px-4">
            <i class="bi bi-printer-fill me-2"></i> Cetak Invoice
        </button>
    </div>

    <div class="card invoice-card border-0 rounded-0 mx-auto" style="max-width: 800px; box-shadow: 0 10px 30px rgba(0,0,0,0.08);">
        <div class="card-body p-sm-5 p-4 position-relative">
            <div class="position-absolute top-0 end-0 p-4 opacity-10 d-none d-sm-block pointer-events-none">
                <i class="bi bi-shield-check" style="font-size: 15rem; color: #1e3a5f;"></i>
            </div>

            <div class="row align-items-start mb-5 position-relative z-1">
                <div class="col-7">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="bg-primary text-white rounded p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-car-front-fill fs-5"></i>
                        </div>
                        <h2 class="fw-black mb-0 text-dark" style="font-weight: 900; letter-spacing: -1px;">AUTOCARE</h2>
                    </div>
                    <p class="text-secondary mb-0 small">Jl. Raya Bengkel No. 123, Kota Servis</p>
                    <p class="text-secondary mb-0 small">Telp: 0812-3456-7890</p>
                </div>
                <div class="col-5 text-end">
                    <h4 class="fw-bold text-muted mb-1 tracking-widest">INVOICE</h4>
                    <h5 class="text-dark fw-bold mb-3">#TRX-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</h5>
                    <div class="text-secondary small">
                        <span class="d-block">Tanggal: <span class="fw-semibold text-dark">{{ $transaksi->tanggal->format('d M Y') }}</span></span>
                        <span class="d-block">Kasir: <span class="fw-semibold text-dark">{{ auth()->user()->name }}</span></span>
                    </div>
                </div>
            </div>

            <div class="row mb-5 position-relative z-1">
                <div class="col-6">
                    <div class="p-3 bg-light rounded-3 border h-100">
                        <h6 class="fw-bold text-uppercase text-muted small mb-3">Informasi Pelanggan</h6>
                        <h6 class="fw-bold text-dark mb-1">{{ $transaksi->kendaraan->user?->name ?? 'Pelanggan Umum (Non-Member)' }}</h6>
                        @if($transaksi->kendaraan->user)
                            <p class="text-secondary small mb-0">{{ $transaksi->kendaraan->user->email }}</p>
                        @endif
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 bg-light rounded-3 border h-100">
                        <h6 class="fw-bold text-uppercase text-muted small mb-3">Detail Kendaraan</h6>
                        <table class="table table-sm table-borderless mb-0 small">
                            <tr>
                                <td class="text-secondary pb-1 px-0" width="40%">Plat Nomor</td>
                                <td class="fw-bold text-dark pb-1 px-0">: {{ $transaksi->kendaraan->plat_nomor }}</td>
                            </tr>
                            <tr>
                                <td class="text-secondary pb-1 px-0">Kendaraan</td>
                                <td class="fw-semibold text-dark pb-1 px-0">: {{ $transaksi->kendaraan->merek }} {{ $transaksi->kendaraan->tipe }}</td>
                            </tr>
                            <tr>
                                <td class="text-secondary pb-0 px-0">Odometer</td>
                                <td class="fw-semibold text-dark pb-0 px-0">: {{ $transaksi->kilometer_sekarang ? number_format($transaksi->kilometer_sekarang, 0, ',', '.') . ' km' : '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold text-uppercase text-muted small mb-3">Rincian Jasa & Layanan</h6>
            <div class="table-responsive mb-4 position-relative z-1">
                <table class="table border-top border-bottom">
                    <thead>
                        <tr>
                            <th class="bg-transparent text-secondary small py-3" width="5%">NO</th>
                            <th class="bg-transparent text-secondary small py-3">DESKRIPSI LAYANAN</th>
                            <th class="bg-transparent text-secondary small py-3 text-end" width="25%">SUBTOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi->detailTransaksis as $d)
                            <tr>
                                <td class="py-3 text-secondary">{{ $loop->iteration }}</td>
                                <td class="py-3 fw-medium text-dark">{{ $d->layanan->nama_layanan }}</td>
                                <td class="py-3 text-end fw-medium text-dark">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="row justify-content-end position-relative z-1">
                <div class="col-md-5">
                    <div class="d-flex justify-content-between px-3 py-2 mb-2">
                        <span class="text-secondary fw-semibold">Subtotal</span>
                        <span class="fw-semibold text-dark">Rp {{ number_format($transaksi->total_biaya, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between p-3 rounded-3" style="background-color: #f1f5f9; border-left: 4px solid #2563eb; -webkit-print-color-adjust: exact; print-color-adjust: exact;">
                        <span class="fw-bold text-dark fs-5">TOTAL</span>
                        <span class="fw-bold text-primary fs-5">Rp {{ number_format($transaksi->total_biaya, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="row mt-5 pt-4 border-top position-relative z-1">
                <div class="col-6">
                    <p class="text-secondary small mb-1">Terima kasih atas kepercayaannya.</p>
                    <p class="text-secondary small fw-medium">Kritik & Saran: CS AutoCare (0812-3456-7890)</p>
                </div>
                <div class="col-6 text-end">
                    <p class="text-secondary small mb-5">Hormat Kami,</p>
                    <p class="fw-bold text-dark mb-0">( {{ auth()->user()->name }} )</p>
                    <p class="text-muted small">AutoCare Management</p>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* CSS Khusus Print agar sempurna di kertas A4 */
        @media print {
            body { background-color: #fff !important; margin: 0; padding: 0; }
            .sidebar, .topbar, .no-print { display: none !important; }
            .main-content { margin-left: 0 !important; width: 100% !important; }
            .content-area { padding: 0 !important; }
            .invoice-card { box-shadow: none !important; border: none !important; width: 100% !important; max-width: 100% !important; }
            .card-body { padding: 0 !important; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            @page { margin: 1cm; size: auto; }
        }
    </style>
@endsection