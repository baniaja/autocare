@extends('layouts.admin')

@section('title', 'Transaksi - AutoCare')
@section('page-title', 'Manajemen Transaksi Servis')

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark">Daftar Antrean Booking & Transaksi</h5>
            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                <i class="bi bi-clock-history me-1"></i> Approval System
            </span>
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
                            <th class="text-uppercase text-secondary small fw-bold py-3">Status</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3 text-end rounded-end px-3" width="22%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($transaksis as $t)
                            <tr>
                                <td class="px-3 text-secondary">{{ $loop->iteration + ($transaksis->currentPage() - 1) * $transaksis->perPage() }}</td>
                                <td class="text-secondary fw-medium">
                                    <i class="bi bi-calendar-event me-1"></i> {{ $t->tanggal->format('d M Y') }}
                                </td>
                                <td>
                                    <span class="badge bg-dark border border-secondary text-white px-2 py-1 rounded-2 shadow-sm" style="font-size: 0.85rem; letter-spacing: 1px;">
                                        {{ $t->kendaraan->plat_nomor }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $t->kendaraan->user?->name ?? 'Non-Member' }}</div>
                                    <div class="small text-muted">{{ $t->kendaraan->merek }} {{ $t->kendaraan->tipe }}</div>
                                </td>
                                <td>
                                    @if($t->status == 'menunggu')
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu</span>
                                    @elseif($t->status == 'diproses')
                                        <span class="badge bg-info text-white px-3 py-2 rounded-pill">Diproses</span>
                                    @elseif($t->status == 'selesai')
                                        <span class="badge bg-success text-white px-3 py-2 rounded-pill">Selesai</span>
                                    @elseif($t->status == 'dibatalkan')
                                        <span class="badge bg-danger text-white px-3 py-2 rounded-pill">Dibatalkan</span>
                                    @endif
                                </td>
                                <td class="text-end px-3">
                                    <div class="d-flex justify-content-end gap-2">
                                        @if($t->status == 'menunggu')
                                            <form action="{{ route('admin.transaksi.proses', $t) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary rounded-3 px-2 py-1" title="Terima & Proses">
                                                    <i class="bi bi-play-fill"></i> Proses
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.transaksi.batal', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin MENOLAK booking ini?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1" title="Tolak Booking">
                                                    <i class="bi bi-x-circle"></i> Tolak
                                                </button>
                                            </form>
                                        @elseif($t->status == 'diproses')
                                            <a href="{{ route('admin.transaksi.selesai', $t) }}" class="btn btn-sm btn-success rounded-3 px-2 py-1" title="Selesaikan & Bayar">
                                                <i class="bi bi-check-circle-fill"></i> Selesai
                                            </a>
                                            <form action="{{ route('admin.transaksi.batal', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin MEMBATALKAN servis yang sedang diproses ini?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1" title="Batalkan Servis">
                                                    <i class="bi bi-x-circle"></i> Batal
                                                </button>
                                            </form>
                                        @elseif($t->status == 'selesai')
                                            <a href="{{ route('admin.transaksi.show', $t) }}" class="btn btn-sm btn-light text-info rounded-3 border px-2 py-1" title="Lihat Invoice">
                                                <i class="bi bi-receipt"></i> Invoice
                                            </a>
                                        @endif
                                        
                                        <form action="{{ route('admin.transaksi.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light text-danger rounded-3 border px-2 py-1" title="Hapus Permanen">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted d-flex flex-column align-items-center">
                                        <i class="bi bi-clipboard-x fs-1 text-light mb-2" style="color: #cbd5e1 !important;"></i>
                                        <span class="fw-medium">Belum ada transaksi</span>
                                        <small>Booking dari pelanggan akan muncul di sini.</small>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($transaksis->hasPages())
            <div class="card-footer bg-white border-top px-4 py-3 rounded-bottom-4 d-flex justify-content-end align-items-center m-0">
                {{ $transaksis->links('pagination::bootstrap-5') }}
            </div>
            
            <style>
                /* Menghilangkan margin berlebih bawaan pagination laravel */
                .card-footer nav, .card-footer ul { margin-bottom: 0 !important; }
            </style>
        @endif
    </div>
@endsection