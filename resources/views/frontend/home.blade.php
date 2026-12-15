@extends('layouts.frontend')

@section('title', 'MerchEvent UNPAM - Katalog Data Merchandise Event')

@section('wave_banner')
<div class="wave-banner">
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path class="wave-fill" d="M0,48 C260,115 560,85 880,35 C1120,-2 1300,32 1440,68 L1440,120 L0,120 Z"></path>
    </svg>
</div>
@endsection

@section('content')
<!-- Hero Spotlight (sesuai Contoh View) -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="row justify-content-center align-items-center g-4 g-lg-5">
            <div class="col-auto">
                <div class="hero-avatar-wrap">
                    <img src="{{ asset('images/profile-ilham.jpg') }}" alt="Foto Ilham Pangestu">
                </div>
            </div>
            <div class="col-md-6 text-center text-md-start">
                <h1 class="display-5 fw-bold mb-1">Ilham Pangestu</h1>
                <p class="fs-5 mb-4" style="color: #818cf8;">Mahasiswa Unpam</p>
                <div class="d-flex flex-wrap justify-content-center justify-content-md-start gap-2">
                    <button type="button" class="btn btn-indigo px-4 py-2 rounded-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#profileDetailModal">
                        View Detail <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                    <a href="#katalog-section" class="btn btn-outline-secondary px-4 py-2 rounded-3">
                        Katalog Merchandise
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Detail Profil Mahasiswa -->
<div class="modal fade" id="profileDetailModal" tabindex="-1" aria-labelledby="profileDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title h5 fw-bold" id="profileDetailModalLabel">Profil Mahasiswa</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <img src="{{ asset('images/profile-ilham.jpg') }}" alt="Ilham Pangestu" class="rounded-circle border" style="width: 72px; height: 72px; object-fit: cover; object-position: center 20%;">
                    <div>
                        <div class="fw-bold fs-5">Ilham Pangestu</div>
                        <div class="text-primary small fw-semibold">Mahasiswa Unpam</div>
                    </div>
                </div>
                <table class="table table-sm table-borderless mb-0 small">
                    <tr>
                        <th class="text-muted ps-0" style="width: 140px;">NIM</th>
                        <td class="fw-semibold font-monospace">251011700008</td>
                    </tr>
                    <tr>
                        <th class="text-muted ps-0">Program Studi</th>
                        <td>Sistem Informasi S-1</td>
                    </tr>
                    <tr>
                        <th class="text-muted ps-0">Fakultas</th>
                        <td>Ilmu Komputer</td>
                    </tr>
                    <tr>
                        <th class="text-muted ps-0">Universitas</th>
                        <td>Universitas Pamulang</td>
                    </tr>
                    <tr>
                        <th class="text-muted ps-0">Mata Kuliah</th>
                        <td>Rekayasa Web</td>
                    </tr>
                    <tr>
                        <th class="text-muted ps-0">Kategori UAS</th>
                        <td>Data Merchandise Event (Digit Terakhir 8)</td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Tutup</button>
                <a href="#katalog-section" class="btn btn-indigo rounded-3" data-bs-dismiss="modal" onclick="document.getElementById('katalog-section').scrollIntoView({behavior: 'smooth'})">
                    Lihat Katalog
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Statistik -->
<section id="event-stats" class="py-3">
    <div class="container">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card border-0 bg-body-tertiary rounded-4 p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="small text-muted">Total Jenis Merchandise</div>
                            <div class="fs-3 fw-bold">{{ $stats['total_produk'] }} Item</div>
                        </div>
                        <span class="bg-primary-subtle text-primary rounded-3 p-3 fs-4"><i class="bi bi-bag-fill"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 bg-body-tertiary rounded-4 p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="small text-muted">Event Terkait</div>
                            <div class="fs-3 fw-bold">{{ $stats['total_event'] }} Event</div>
                        </div>
                        <span class="bg-info-subtle text-info rounded-3 p-3 fs-4"><i class="bi bi-calendar-event-fill"></i></span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 bg-body-tertiary rounded-4 p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="small text-muted">Total Stok Tersedia</div>
                            <div class="fs-3 fw-bold">{{ number_format($stats['total_stok'], 0, ',', '.') }} Unit</div>
                        </div>
                        <span class="bg-success-subtle text-success rounded-3 p-3 fs-4"><i class="bi bi-box-seam-fill"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Katalog Data Merchandise Event -->
<section id="katalog-section" class="py-5">
    <div class="container">
        <div class="card border shadow-sm rounded-4 mb-4">
            <div class="card-body p-3 p-md-4">
                <form method="GET" action="{{ route('home') }}" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="searchInput" class="form-label small fw-semibold text-muted mb-1">Cari Merchandise / Kode / Event</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="searchInput" name="q" value="{{ $search }}" class="form-control" placeholder="Contoh: Kaos, MRC-001, Tech Fest...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="eventFilter" class="form-label small fw-semibold text-muted mb-1">Event Terkait</label>
                        <select id="eventFilter" name="event" class="form-select">
                            <option value="">Semua Event</option>
                            @foreach ($events as $ev)
                                <option value="{{ $ev }}" @selected($selectedEvent === $ev)>{{ $ev }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="categoryFilter" class="form-label small fw-semibold text-muted mb-1">Kategori</label>
                        <select id="categoryFilter" name="kategori" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected($selectedCategory === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-indigo w-100">Filter</button>
                        @if ($search !== '' || $selectedEvent !== '' || $selectedCategory !== '')
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary" title="Reset Filter">
                                <i class="bi bi-arrow-counterclockwise"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 fw-bold mb-0">Daftar Merchandise Event</h2>
            <span class="text-muted small">Menampilkan {{ $merchandises->count() }} dari {{ $merchandises->total() }} item</span>
        </div>

        @if ($merchandises->isEmpty())
            <div class="card border shadow-sm rounded-4 text-center py-5">
                <div class="card-body">
                    <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                    <h3 class="h5 fw-semibold">Merchandise Tidak Ditemukan</h3>
                    <p class="text-muted mb-3">Tidak ada data merchandise yang cocok dengan kriteria pencarian Anda.</p>
                    <a href="{{ route('home') }}" class="btn btn-indigo rounded-pill px-4">Tampilkan Semua</a>
                </div>
            </div>
        @else
            <div class="row g-4">
                @foreach ($merchandises as $item)
                    <div class="col-sm-6 col-lg-4">
                        <article class="merch-card h-100 d-flex flex-column">
                            <div class="position-relative">
                                @if ($item->gambar_url)
                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_barang }}" class="merch-thumb">
                                @else
                                    <div class="merch-thumb d-flex align-items-center justify-content-center text-muted">
                                        <i class="bi bi-image fs-1"></i>
                                    </div>
                                @endif
                                <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-3 font-monospace">
                                    {{ $item->id_barang }}
                                </span>
                                @if ($item->stok > 10)
                                    <span class="badge bg-success position-absolute top-0 end-0 m-3">
                                        Stok: {{ $item->stok }}
                                    </span>
                                @elseif ($item->stok > 0)
                                    <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-3">
                                        Sisa {{ $item->stok }}
                                    </span>
                                @else
                                    <span class="badge bg-danger position-absolute top-0 end-0 m-3">
                                        Habis
                                    </span>
                                @endif
                            </div>

                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                    <span class="badge bg-primary-subtle text-primary rounded-pill text-truncate" style="max-width: 72%;">
                                        <i class="bi bi-calendar-event me-1"></i>{{ $item->event_terkait }}
                                    </span>
                                    @if ($item->kategori)
                                        <span class="small text-muted">{{ $item->kategori }}</span>
                                    @endif
                                </div>

                                <h3 class="h5 fw-bold mb-2">{{ $item->nama_barang }}</h3>
                                <p class="text-muted small mb-3 flex-grow-1">
                                    {{ \Illuminate\Support\Str::limit($item->deskripsi ?: 'Merchandise resmi edisi terbatas untuk event ' . $item->event_terkait . '.', 95) }}
                                </p>

                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <div>
                                        <div class="small text-muted">Harga</div>
                                        <div class="fs-5 fw-bold text-primary">{{ $item->harga_format }}</div>
                                    </div>
                                    <a href="{{ route('katalog.show', $item) }}" class="btn btn-indigo btn-sm rounded-3 px-3">
                                        View Detail <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $merchandises->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</section>
@endsection
