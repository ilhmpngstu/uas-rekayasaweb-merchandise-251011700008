@extends('layouts.backend')

@section('title', 'Detail Merchandise - Admin')
@section('page-title', 'Detail Data Merchandise Event')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h5 fw-bold mb-0">Detail Merchandise: {{ $merchandise->id_barang }}</h2>
                <div class="d-flex gap-2">
                    <a href="{{ route('merchandise.edit', $merchandise) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square me-1"></i>Edit
                    </a>
                    <a href="{{ route('merchandise.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-4 align-items-start">
                    <div class="col-md-5 text-center">
                        @if ($merchandise->gambar_url)
                            <img src="{{ $merchandise->gambar_url }}" alt="{{ $merchandise->nama_barang }}" class="img-fluid rounded-3 border shadow-sm" style="max-height: 280px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded-3 border py-5 text-muted">
                                <i class="bi bi-image fs-1 d-block mb-2"></i>Tidak ada gambar
                            </div>
                        @endif
                    </div>
                    <div class="col-md-7">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th class="text-muted ps-0" style="width: 150px;">ID Barang</th>
                                <td class="font-monospace fw-bold">{{ $merchandise->id_barang }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Nama Barang</th>
                                <td class="fw-bold">{{ $merchandise->nama_barang }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Event Terkait</th>
                                <td>{{ $merchandise->event_terkait }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Kategori</th>
                                <td>{{ $merchandise->kategori ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Harga</th>
                                <td class="fw-bold text-primary fs-5">{{ $merchandise->harga_format }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0">Stok</th>
                                <td><span class="badge bg-primary">{{ $merchandise->stok }} unit</span></td>
                            </tr>
                            <tr>
                                <th class="text-muted ps-0 align-top">Deskripsi</th>
                                <td class="text-secondary">{{ $merchandise->deskripsi ?: '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
