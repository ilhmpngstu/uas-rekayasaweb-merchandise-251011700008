@extends('layouts.frontend')

@section('title', $merchandise->nama_barang . ' - MerchEvent UNPAM')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $merchandise->id_barang }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
        <div class="row g-0">
            <div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-4">
                @if ($merchandise->gambar_url)
                    <img src="{{ $merchandise->gambar_url }}" alt="{{ $merchandise->nama_barang }}" class="img-fluid rounded-3 shadow-sm" style="max-height: 360px; object-fit: cover;">
                @else
                    <div class="text-muted text-center py-5">
                        <i class="bi bi-image fs-1 d-block mb-2"></i>
                        Tidak ada gambar
                    </div>
                @endif
            </div>
            <div class="col-md-7 p-4 p-lg-5 d-flex flex-column">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge bg-dark font-monospace px-3 py-2">{{ $merchandise->id_barang }}</span>
                    <span class="badge bg-primary-subtle text-primary px-3 py-2">
                        <i class="bi bi-calendar-event me-1"></i>{{ $merchandise->event_terkait }}
                    </span>
                    @if ($merchandise->kategori)
                        <span class="badge bg-secondary-subtle text-secondary px-3 py-2">{{ $merchandise->kategori }}</span>
                    @endif
                </div>

                <h1 class="h2 fw-bold mb-3">{{ $merchandise->nama_barang }}</h1>
                <div class="fs-3 fw-bold text-primary mb-4">{{ $merchandise->harga_format }}</div>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 bg-light rounded-3">
                            <div class="small text-muted">Status Stok</div>
                            <div class="fw-semibold">
                                @if ($merchandise->stok > 10)
                                    <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Tersedia ({{ $merchandise->stok }} unit)</span>
                                @elseif ($merchandise->stok > 0)
                                    <span class="text-warning"><i class="bi bi-exclamation-triangle-fill me-1"></i>Stok Terbatas ({{ $merchandise->stok }} unit)</span>
                                @else
                                    <span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i>Stok Habis</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 bg-light rounded-3">
                            <div class="small text-muted">Event Terkait</div>
                            <div class="fw-semibold">{{ $merchandise->event_terkait }}</div>
                        </div>
                    </div>
                </div>

                <h2 class="h6 fw-bold text-uppercase text-muted">Deskripsi Produk</h2>
                <p class="text-secondary mb-4 flex-grow-1">
                    {{ $merchandise->deskripsi ?: 'Merchandise resmi yang diterbitkan khusus untuk memeriahkan kegiatan ' . $merchandise->event_terkait . '.' }}
                </p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog
                    </a>
                    @auth
                        <a href="{{ route('merchandise.edit', $merchandise) }}" class="btn btn-primary rounded-pill px-4">
                            <i class="bi bi-pencil-square me-1"></i>Edit di Admin
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <h2 class="h5 fw-bold mb-3">Merchandise Lainnya di {{ $merchandise->event_terkait }}</h2>
        <div class="row g-4">
            @foreach ($related as $rel)
                <div class="col-md-4">
                    <div class="merch-card h-100 p-3 d-flex align-items-center gap-3">
                        @if ($rel->gambar_url)
                            <img src="{{ $rel->gambar_url }}" alt="{{ $rel->nama_barang }}" class="rounded-3" style="width: 78px; height: 78px; object-fit: cover;">
                        @endif
                        <div class="overflow-hidden">
                            <div class="small text-muted font-monospace">{{ $rel->id_barang }}</div>
                            <a href="{{ route('katalog.show', $rel) }}" class="fw-semibold text-dark text-decoration-none d-block text-truncate">
                                {{ $rel->nama_barang }}
                            </a>
                            <div class="text-primary fw-bold small">{{ $rel->harga_format }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
