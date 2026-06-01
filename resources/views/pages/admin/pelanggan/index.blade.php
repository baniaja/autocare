@extends('layouts.admin')

@section('title', 'Data Pelanggan - AutoCare')
@section('page-title', 'Data Pelanggan & Kendaraan')

@section('content')
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark">Daftar Pelanggan Terdaftar</h5>
            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                <i class="bi bi-shield-lock me-1"></i> Read Only
            </span>
        </div>
        
        <div class="card-body px-4 pb-4 pt-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #f8fafc;">
                        <tr>
                            <th class="text-uppercase text-secondary small fw-bold py-3 px-3 rounded-start" width="5%">No</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3">Nama Pelanggan</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3">Kontak / Email</th>
                            <th class="text-uppercase text-secondary small fw-bold py-3">Kendaraan Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        @forelse($pelanggans as $p)
                            <tr>
                                <td class="px-3 text-secondary">{{ $loop->iteration + ($pelanggans->currentPage() - 1) * $pelanggans->perPage() }}</td>
                                
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-person-fill fs-5"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $p->name }}</div>
                                            <div class="text-muted small">ID: USR-{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="text-secondary">
                                    <i class="bi bi-envelope me-1 text-muted"></i> {{ $p->email }}
                                </td>
                                
                                <td>
                                    @forelse($p->kendaraans as $k)
                                        <div class="mb-1">
                                            <span class="badge bg-dark border border-secondary text-white px-2 py-1 rounded-2 shadow-sm" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                                                <i class="bi bi-car-front-fill me-1"></i> {{ $k->plat_nomor }}
                                            </span>
                                            <span class="text-muted small ms-1">{{ $k->merek }} {{ $k->tipe }}</span>
                                        </div>
                                    @empty
                                        <span class="badge bg-light text-muted border px-2 py-1">
                                            <i class="bi bi-dash-circle me-1"></i> Belum ada kendaraan
                                        </span>
                                    @endforelse
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted d-flex flex-column align-items-center">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                            <i class="bi bi-people-fill fs-1 text-secondary"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark">Belum ada pelanggan</h6>
                                        <span class="small">Saat ini belum ada pelanggan yang mendaftar ke sistem.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($pelanggans->hasPages())
            <div class="card-footer bg-white border-top px-4 py-3 rounded-bottom-4">
                {{ $pelanggans->links() }}
            </div>
        @endif
    </div>
@endsection