@extends('layouts.user')

@section('title', 'Booking Servis - AutoCare')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
                    <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-calendar-check text-primary"></i> Booking Servis Baru
                    </h5>
                    <p class="text-muted small mt-1 mb-0">Pilih kendaraan, tanggal, dan layanan yang diinginkan.</p>
                </div>
                
                <div class="card-body px-4 pb-4">
                    <form action="{{ route('user.booking.store') }}" method="POST" id="formBooking">
                        @csrf

                        <div class="mb-4">
                            <label for="kendaraan_id" class="form-label fw-semibold text-secondary small">PILIH KENDARAAN</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-car-front"></i></span>
                                <select class="form-select border-start-0 bg-light fw-bold @error('kendaraan_id') is-invalid @enderror" id="kendaraan_id" name="kendaraan_id" required>
                                    <option value="">-- Pilih Kendaraan --</option>
                                    @foreach($kendaraans as $k)
                                        <option value="{{ $k->id }}" {{ old('kendaraan_id') == $k->id ? 'selected' : '' }}>
                                            {{ $k->plat_nomor }} - {{ $k->merek }} {{ $k->tipe }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('kendaraan_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            @if($kendaraans->isEmpty())
                                <div class="alert alert-warning border-0 rounded-3 py-2 mt-2 small">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Anda belum memiliki kendaraan. 
                                    <a href="{{ route('user.kendaraan.create') }}" class="fw-bold">Tambah kendaraan dulu</a>.
                                </div>
                            @endif
                        </div>

                        <div class="mb-4">
                            <label for="tanggal" class="form-label fw-semibold text-secondary small">TANGGAL SERVIS</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-calendar-event"></i></span>
                                <input type="date" class="form-control border-start-0 bg-light fw-medium @error('tanggal') is-invalid @enderror" id="tanggal" name="tanggal" value="{{ old('tanggal', now()->addDay()->format('Y-m-d')) }}" required min="{{ now()->format('Y-m-d') }}">
                            </div>
                            @error('tanggal')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary small d-block mb-3">PILIH LAYANAN</label>
                            @error('layanan_ids')<div class="alert alert-danger py-2 small">{{ $message }}</div>@enderror
                            
                            @if($layanans->isEmpty())
                                <div class="alert alert-warning border-0 rounded-4 py-3 shadow-sm">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Belum ada layanan tersedia.
                                </div>
                            @else
                                <div class="row g-3">
                                    @foreach($layanans as $l)
                                        <div class="col-md-6">
                                            <label class="w-100 m-0" style="cursor: pointer;">
                                                <div class="border rounded-3 p-3 h-100 d-flex align-items-start gap-3 bg-white hover-shadow transition-all" style="transition: all 0.2s;">
                                                    <div class="form-check mt-1">
                                                        <input class="form-check-input layanan-check" style="transform: scale(1.2);" type="checkbox" name="layanan_ids[]" value="{{ $l->id }}" data-harga="{{ $l->harga }}" {{ (is_array(old('layanan_ids')) && in_array($l->id, old('layanan_ids'))) ? 'checked' : '' }}>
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

                        <div class="bg-light rounded-4 p-4 d-flex justify-content-between align-items-center mb-4 border">
                            <div>
                                <span class="d-block text-muted small fw-semibold mb-1">ESTIMASI BIAYA</span>
                                <span class="fs-2 fw-bold text-primary" style="letter-spacing: -1px;">Rp <span id="totalBiaya">0</span></span>
                                <div class="text-muted small mt-1">*Harga final ditentukan admin setelah pemeriksaan</div>
                            </div>
                            <i class="bi bi-calculator opacity-25" style="font-size: 3rem;"></i>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('user.dashboard') }}" class="btn btn-light border px-4 rounded-3 py-2">Batal</a>
                            <button type="submit" class="btn btn-primary px-5 rounded-3 py-2 shadow-sm d-flex align-items-center gap-2 fw-semibold" {{ $kendaraans->isEmpty() || $layanans->isEmpty() ? 'disabled' : '' }}>
                                <i class="bi bi-send"></i> Kirim Booking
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

        function hitungTotal() {
            let total = 0;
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

        // Hitung total saat load jika ada old value
        hitungTotal();
    });
</script>
@endsection