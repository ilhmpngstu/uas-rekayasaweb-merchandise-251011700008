@extends('layouts.backend')

@section('title', 'Dashboard - MerchEvent UNPAM')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Merchandise</div>
                    <div class="fs-3 fw-bold mt-1">{{ $totalProduk }}</div>
                </div>
                <span class="bg-primary-subtle text-primary rounded-3 p-3 fs-4">
                    <i class="bi bi-bag-fill"></i>
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Stok Unit</div>
                    <div class="fs-3 fw-bold mt-1">{{ number_format($totalStok, 0, ',', '.') }}</div>
                </div>
                <span class="bg-success-subtle text-success rounded-3 p-3 fs-4">
                    <i class="bi bi-boxes"></i>
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Event Terkait</div>
                    <div class="fs-3 fw-bold mt-1">{{ $totalEvent }}</div>
                </div>
                <span class="bg-info-subtle text-info rounded-3 p-3 fs-4">
                    <i class="bi bi-calendar-event-fill"></i>
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Nilai Stok</div>
                    <div class="fs-5 fw-bold mt-1 text-primary">Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
                </div>
                <span class="bg-warning-subtle text-warning rounded-3 p-3 fs-4">
                    <i class="bi bi-cash-stack"></i>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('merchandise.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Tambah Merchandise Baru
    </a>
    <a href="{{ route('merchandise.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-table me-1"></i>Kelola Tabel Merchandise
    </a>
    <a href="{{ route('merchandise.export-pdf') }}" class="btn btn-danger">
        <i class="bi bi-file-earmark-pdf me-1"></i>Download Laporan PDF
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Merchandise Terbaru</h2>
                <a href="{{ route('merchandise.index') }}" class="small text-decoration-none">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>ID Barang</th>
                            <th>Nama Barang</th>
                            <th>Event Terkait</th>
                            <th>Harga</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($terbaru as $item)
                            <tr>
                                <td class="font-monospace small fw-semibold">{{ $item->id_barang }}</td>
                                <td>{{ $item->nama_barang }}</td>
                                <td class="small text-muted">{{ $item->event_terkait }}</td>
                                <td class="fw-semibold">{{ $item->harga_format }}</td>
                                <td><span class="badge bg-secondary">{{ $item->stok }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data merchandise.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0 text-warning-emphasis">
                    <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>Peringatan Stok Menipis (&le; 10)
                </h2>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse ($stokMenipis as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <div class="fw-semibold">{{ $item->nama_barang }}</div>
                                <small class="text-muted">{{ $item->id_barang }} &bull; {{ $item->event_terkait }}</small>
                            </div>
                            <span class="badge {{ $item->stok === 0 ? 'bg-danger' : 'bg-warning text-dark' }} rounded-pill">
                                {{ $item->stok }} unit
                            </span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">
                            Semua stok merchandise dalam kondisi aman.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
