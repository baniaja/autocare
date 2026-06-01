@extends('layouts.admin')

@section('title', 'Selesaikan Transaksi - AutoCare')
@section('page-title', 'Selesaikan & Bayar')

@section('content')
    <div class="row">
        <div class="col-12 col-xl-10">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
                    <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-success"></i> Form Penyelesaian Servis
                    </h5>
                    <p class="text-muted small mt-1 mb-0">Masukkan kilometer dan tambahkan layanan jika diperlukan.</p>
                </div>
                
                <div class="card-body px-4 pb-4">
                    <div class="bg-primary bg-opacity-10 rounded-4 p-3 mb-4 border border-primary border-opacity-25">
                        <h6 class="fw-bold text-primary mb-3"><i class="bi bi-info-circle me-1"></i> Detail Booking</h6>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <span class="d-block text-muted small">Plat Nomor</span>
                                <span class="fw-bold text-dark">{{ $transaksi->kendaraan->plat_nomor }}</span>
                            </div>
                            <div class="col-md-3">
                                <span class="d-block text-muted small">Kendaraan</span>
                                <span class="fw-semibold text-dark">{{ $transaksi->kendaraan->merek }} {{ $transaksi->kendaraan->tipe }}</span>
                            </div>
                            <div class="col-md-3">
                                <span class="d-block text-muted small">Pemilik</span>
                                <span class="fw-semibold text-dark">{{ $transaksi->kendaraan->user?->name ?? 'Non-Member' }}</span>
                            </div>
                            <div class="col-md-3">
                                <span class="d-block text-muted small">Tanggal Booking</span>
                                <span class="fw-semibold text-dark">{{ $transaksi->tanggal->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-secondary small mb-3 text-uppercase">Layanan yang Dipesan</h6>
                    <div class="table-responsive mb-4">
                        <table class="table table-borderless align-middle mb-0">
                            <thead class="border-bottom">
                                <tr>
                                    <th class="text-muted small py-2 px-0">No</th>
                                    <th class="text-muted small py-2 px-0">Layanan</th>
                                    <th class="text-muted small py-2 px-0 text-end">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaksi->detailTransaksis as $d)
                                    <tr class="border-bottom border-light">
                                        <td class="py-2 px-0 text-muted">{{ $loop->iteration }}</td>
                                        <td class="py-2 px-0 fw-medium text-dark">{{ $d->layanan->nama_layanan }}</td>
                                        <td class="py-2 px-0 text-end text-dark">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <hr class="my-4 text-light">

                    <form action="{{ route('admin.transaksi.selesai.post', $transaksi) }}" method="POST" id="formSelesai">
                        @csrf

                        <div class="mb-4">
                            <label for="kilometer_sekarang" class="form-label fw-semibold text-secondary small">KILOMETER SAAT INI</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-speedometer2"></i></span>
                                <input type="number" class="form-control border-start-0 bg-light fw-bold @error('kilometer_sekarang') is-invalid @enderror" id="kilometer_sekarang" name="kilometer_sekarang" placeholder="0" min="0" required>
                                <span class="input-group-text bg-white">km</span>
                            </div>
                            @error('kilometer_sekarang')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary small d-block mb-3">TAMBAHAN LAYANAN (OPSIONAL)</label>
                            @if($layanans->isEmpty())
                                <div class="alert alert-warning border-0 rounded-4 py-3 shadow-sm">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Belum ada master layanan.
                                </div>
                            @else
                                <div class="row g-3">
                                    @foreach($layanans as $l)
                                        <div class="col-md-6 col-lg-4">
                                            <label class="w-100 m-0" style="cursor: pointer;">
                                                <div class="border rounded-3 p-3 h-100 d-flex align-items-start gap-3 bg-white hover-shadow transition-all" style="transition: all 0.2s;">
                                                    <div class="form-check mt-1">
                                                        <input class="form-check-input layanan-check" style="transform: scale(1.2);" type="checkbox" name="layanan_tambahan_ids[]" value="{{ $l->id }}" data-harga="{{ $l->harga }}">
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold text-dark lh-sm mb-1">{{ $l->nama_layanan }}</div>
                                                        <div class="text-primary fw-bold small">Rp {{ number_format($l->harga, 0, ',', '.') }}</div>
                                                    </div>
                                                </div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="bg-dark text-white rounded-4 p-4 d-flex justify-content-between align-items-center mb-4 shadow-sm" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);">
                            <div>
                                <span class="d-block text-white-50 small fw-semibold mb-1">TOTAL BIAYA AKHIR</span>
                                <span class="fs-2 fw-bold text-success" style="letter-spacing: -1px;">Rp <span id="totalBiaya">{{ number_format($transaksi->detailTransaksis->sum('harga_satuan'), 0, ',', '.') }}</span></span>
                            </div>
                            <i class="bi bi-calculator opacity-25" style="font-size: 3.5rem;"></i>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-light border px-4 rounded-3 py-2">Batal</a>
                            <button type="submit" class="btn btn-success px-5 rounded-3 py-2 shadow-sm d-flex align-items-center gap-2 fw-semibold">
                                <i class="bi bi-check-circle-fill"></i> Selesaikan & Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<style>
    .hover-shadow:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-color: #3b82f6 !important; }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const layananChecks = document.querySelectorAll('.layanan-check');
        const totalBiayaEl = document.getElementById('totalBiaya');
        const baseTotal = {{ $transaksi->detailTransaksis->sum('harga_satuan') }};

        function hitungTotal() {
            let total = baseTotal;
            layananChecks.forEach(cb => {
                if (cb.checked) {
                    total += parseInt(cb.dataset.harga);
                    cb.closest('.border').classList.add('border-primary', 'bg-primary', 'bg-opacity-10');
                } else {
                    cb.closest('.border').classList.remove('border-primary', 'bg-primary', 'bg-opacity-10');
                }
            });
            totalBiayaEl.textContent = total.toLocaleString('id-ID');
        }

        layananChecks.forEach(cb => {
            cb.addEventListener('change', hitungTotal);
        });
    });
</script>
@endsection