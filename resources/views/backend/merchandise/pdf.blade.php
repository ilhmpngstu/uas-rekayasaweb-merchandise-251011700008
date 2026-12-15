<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Merchandise Event</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 18px;
        }
        .header {
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header h1 {
            margin: 0;
            font-size: 17px;
            color: #0f172a;
            text-transform: uppercase;
        }
        .header p {
            margin: 3px 0 0;
            color: #475569;
            font-size: 10.5px;
        }
        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .summary td {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 8px 12px;
        }
        .summary .label {
            font-size: 9.5px;
            color: #64748b;
            text-transform: uppercase;
        }
        .summary .value {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 2px;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.data-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            text-align: left;
            padding: 8px;
            font-size: 10.5px;
            border: 1px solid #1e3a8a;
        }
        table.data-table td {
            padding: 7px 8px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
        }
        table.data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .thumb {
            width: 52px;
            height: 38px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
        }
        .footer {
            margin-top: 22px;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Data Merchandise Event</h1>
        <p>Program Studi Sistem Informasi S-1 &bull; Fakultas Ilmu Komputer &bull; Universitas Pamulang</p>
        <p>Dicetak pada: {{ $generatedAt->format('d/m/Y H:i') }} WIB</p>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="label">Total Jenis Merchandise</div>
                <div class="value">{{ $totalProduk }} Item</div>
            </td>
            <td>
                <div class="label">Total Unit Stok</div>
                <div class="value">{{ number_format($totalStok, 0, ',', '.') }} Unit</div>
            </td>
            <td>
                <div class="label">Estimasi Total Nilai Inventori</div>
                <div class="value">Rp {{ number_format($totalNilai, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th class="text-center" style="width: 68px;">Gambar</th>
                <th style="width: 85px;">ID Barang</th>
                <th>Nama Barang</th>
                <th>Event Terkait</th>
                <th class="text-right" style="width: 95px;">Harga</th>
                <th class="text-center" style="width: 55px;">Stok</th>
                <th class="text-right" style="width: 110px;">Subtotal Nilai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $index => $row)
                @php($item = $row['item'])
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        @if ($row['imageDataUri'])
                            <img src="{{ $row['imageDataUri'] }}" alt="{{ $item->nama_barang }}" class="thumb">
                        @else
                            -
                        @endif
                    </td>
                    <td><strong>{{ $item->id_barang }}</strong></td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->event_terkait }}</td>
                    <td class="text-right">{{ $item->harga_format }}</td>
                    <td class="text-center">{{ $item->stok }}</td>
                    <td class="text-right">Rp {{ number_format($item->harga * $item->stok, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data merchandise event.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini digenerate otomatis oleh Sistem Informasi Data Merchandise Event (NIM 251011700008).
    </div>
</body>
</html>
