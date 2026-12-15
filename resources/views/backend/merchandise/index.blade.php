@extends('layouts.backend')

@section('title', 'Data Merchandise Event - Admin')
@section('page-title', 'Data Merchandise Event')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h5 fw-bold mb-0">Daftar Data Merchandise Event</h2>
            <small class="text-muted">Kelola data merchandise, gambar, harga, dan stok event terkait.</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('merchandise.create') }}" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i>Tambah Data
            </a>
            <a href="{{ route('merchandise.export-pdf') }}" class="btn btn-danger btn-sm px-3">
                <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
            </a>
            <a href="{{ route('merchandise.export-pdf', ['preview' => 1]) }}" target="_blank" class="btn btn-outline-secondary btn-sm px-3">
                <i class="bi bi-printer me-1"></i>Preview PDF
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table id="merchandiseTable" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>ID Barang</th>
                        <th>Nama Barang</th>
                        <th>Event Terkait</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($merchandises as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if ($item->gambar_url)
                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_barang }}" class="table-thumb">
                                @else
                                    <span class="badge bg-light text-muted border">No Image</span>
                                @endif
                            </td>
                            <td class="font-monospace fw-semibold">{{ $item->id_barang }}</td>
                            <td>
                                <div class="fw-semibold">{{ $item->nama_barang }}</div>
                                @if ($item->kategori)
                                    <small class="text-muted">{{ $item->kategori }}</small>
                                @endif
                            </td>
                            <td>{{ $item->event_terkait }}</td>
                            <td class="fw-semibold text-nowrap">{{ $item->harga_format }}</td>
                            <td>
                                @if ($item->stok > 10)
                                    <span class="badge bg-success-subtle text-success">{{ $item->stok }}</span>
                                @elseif ($item->stok > 0)
                                    <span class="badge bg-warning-subtle text-warning-emphasis">{{ $item->stok }}</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">0</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('merchandise.show', $item) }}" class="btn btn-info btn-sm text-white" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('merchandise.edit', $item) }}" class="btn btn-warning btn-sm text-dark" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('merchandise.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus merchandise {{ addslashes($item->nama_barang) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#merchandiseTable').DataTable({
            pageLength: 10,
            order: [],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data tersedia",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            },
            columnDefs: [
                { orderable: false, targets: [1, 7] }
            ]
        });
    });
</script>
@endpush
