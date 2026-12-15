<div class="row g-3">
    <div class="col-md-4">
        <label for="id_barang" class="form-label fw-semibold">ID Barang <span class="text-danger">*</span></label>
        <input
            type="text"
            id="id_barang"
            name="id_barang"
            value="{{ old('id_barang', $merchandise->id_barang ?? ($suggestedId ?? '')) }}"
            class="form-control font-monospace @error('id_barang') is-invalid @enderror"
            placeholder="Contoh: MRC-007"
        >
        @error('id_barang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="nama_barang" class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
        <input
            type="text"
            id="nama_barang"
            name="nama_barang"
            value="{{ old('nama_barang', $merchandise->nama_barang ?? '') }}"
            class="form-control @error('nama_barang') is-invalid @enderror"
            placeholder="Contoh: Jaket Varsity Tech Fest"
        >
        @error('nama_barang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="event_terkait" class="form-label fw-semibold">Event Terkait <span class="text-danger">*</span></label>
        <input
            type="text"
            id="event_terkait"
            name="event_terkait"
            value="{{ old('event_terkait', $merchandise->event_terkait ?? '') }}"
            class="form-control @error('event_terkait') is-invalid @enderror"
            placeholder="Contoh: UNPAM Tech Fest 2026"
        >
        @error('event_terkait')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-muted small">(Opsional)</span></label>
        <input
            type="text"
            id="kategori"
            name="kategori"
            value="{{ old('kategori', $merchandise->kategori ?? '') }}"
            class="form-control @error('kategori') is-invalid @enderror"
            placeholder="Contoh: Apparel, Aksesoris, Drinkware"
        >
        @error('kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input
                type="number"
                id="harga"
                name="harga"
                min="0"
                value="{{ old('harga', $merchandise->harga ?? '') }}"
                class="form-control @error('harga') is-invalid @enderror"
                placeholder="50000"
            >
            @error('harga')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
        <input
            type="number"
            id="stok"
            name="stok"
            min="0"
            value="{{ old('stok', $merchandise->stok ?? '') }}"
            class="form-control @error('stok') is-invalid @enderror"
            placeholder="25"
        >
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="gambar" class="form-label fw-semibold">
            Gambar Produk
            @if (empty($merchandise))
                <span class="text-danger">*</span>
            @else
                <span class="text-muted small">(Biarkan kosong jika tidak ingin mengganti gambar)</span>
            @endif
        </label>
        <input
            type="file"
            id="gambar"
            name="gambar"
            accept="image/png,image/jpeg,image/webp"
            class="form-control @error('gambar') is-invalid @enderror"
        >
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <img
                id="previewGambar"
                src="{{ !empty($merchandise) && $merchandise->gambar_url ? $merchandise->gambar_url : '' }}"
                alt="Preview Gambar"
                class="rounded-3 border {{ !empty($merchandise) && $merchandise->gambar_url ? '' : 'd-none' }}"
                style="max-height: 180px; object-fit: cover;"
            >
        </div>
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-muted small">(Opsional)</span></label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="3"
            class="form-control @error('deskripsi') is-invalid @enderror"
            placeholder="Keterangan singkat bahan, ukuran, atau detail merchandise..."
        >{{ old('deskripsi', $merchandise->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('gambar').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const preview = document.getElementById('previewGambar');
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (ev) {
            preview.src = ev.target.result;
            preview.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
