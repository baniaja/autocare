@extends('layouts.admin')

@section('title', 'Master Layanan - AutoCare')
@section('page-title', 'Master Layanan')

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark">Daftar Layanan Servis</h5>
            <a href="{{ route('admin.master-layanan.create') }}" class="btn btn-primary rounded-pill px-3 shadow-sm d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill"></i> Tambah Layanan
            </a>
        </div>
        
        <div class="card-body px-4 pb-4 pt-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #f8fafc;">
                        <tr>
                            <th class="text-uppercase text-secondary small fw-bold py-3 px-3 rounded-start" width="5%">No</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3">Nama Layanan</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3">Harga</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3 text-end rounded-end px-3" width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($layanans as $l)
                            <tr>
                                <td class="px-3 text-secondary">{{ $loop->iteration + ($layanans->currentPage() - 1) * $layanans->perPage() }}</td>
                                <td class="fw-semibold text-dark">{{ $l->nama_layanan }}</td>
                                <td class="text-secondary fw-medium">Rp {{ number_format($l->harga, 0, ',', '.') }}</td>
                                <td class="text-end px-3">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.master-layanan.edit', $l) }}" class="btn btn-sm btn-light text-primary rounded-3 border px-2 py-1" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('admin.master-layanan.destroy', $l) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light text-danger rounded-3 border px-2 py-1" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted d-flex flex-column align-items-center">
                                        <i class="bi bi-inbox-fill fs-1 text-light mb-2" style="color: #cbd5e1 !important;"></i>
                                        <span class="fw-medium">Belum ada data layanan</span>
                                        <small>Klik tombol tambah untuk memulai pencatatan.</small>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($layanans->hasPages())
            <div class="card-footer bg-white border-top px-4 py-3 rounded-bottom-4">
                {{ $layanans->links() }}
            </div>
        @endif
    </div>
@endsection