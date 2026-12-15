<?php

namespace App\Http\Controllers;

use App\Models\Merchandise;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MerchandiseController extends Controller
{
    /**
     * Ringkasan dashboard admin setelah login.
     */
    public function dashboard(): View
    {
        $totalProduk = Merchandise::count();
        $totalStok = (int) Merchandise::sum('stok');
        $totalEvent = Merchandise::distinct('event_terkait')->count('event_terkait');
        $totalNilai = (int) Merchandise::query()
            ->selectRaw('COALESCE(SUM(harga * stok), 0) as total')
            ->value('total');

        $stokMenipis = Merchandise::query()
            ->where('stok', '<=', 10)
            ->orderBy('stok')
            ->take(5)
            ->get();

        $terbaru = Merchandise::query()
            ->latest()
            ->take(5)
            ->get();

        return view('backend.dashboard', compact(
            'totalProduk',
            'totalStok',
            'totalEvent',
            'totalNilai',
            'stokMenipis',
            'terbaru'
        ));
    }

    /**
     * Tampilkan daftar data merchandise event (dengan DataTables).
     */
    public function index(): View
    {
        $merchandises = Merchandise::query()->latest()->get();

        return view('backend.merchandise.index', compact('merchandises'));
    }

    /**
     * Tampilkan form tambah data merchandise event.
     */
    public function create(): View
    {
        $suggestedId = $this->generateNextIdBarang();

        return view('backend.merchandise.create', compact('suggestedId'));
    }

    /**
     * Simpan data merchandise event baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMerchandise($request, isCreate: true);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('merchandise', 'public');
        }

        Merchandise::create($validated);

        return redirect()
            ->route('merchandise.index')
            ->with('success', 'Data merchandise "' . $validated['nama_barang'] . '" berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail data merchandise event.
     */
    public function show(Merchandise $merchandise): View
    {
        return view('backend.merchandise.show', compact('merchandise'));
    }

    /**
     * Tampilkan form edit data merchandise event.
     */
    public function edit(Merchandise $merchandise): View
    {
        return view('backend.merchandise.edit', compact('merchandise'));
    }

    /**
     * Perbarui data merchandise event di database.
     */
    public function update(Request $request, Merchandise $merchandise): RedirectResponse
    {
        $validated = $this->validateMerchandise($request, isCreate: false, merchandise: $merchandise);

        if ($request->hasFile('gambar')) {
            if ($merchandise->gambar && Storage::disk('public')->exists($merchandise->gambar)) {
                Storage::disk('public')->delete($merchandise->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('merchandise', 'public');
        } else {
            unset($validated['gambar']);
        }

        $merchandise->update($validated);

        return redirect()
            ->route('merchandise.index')
            ->with('success', 'Data merchandise "' . $validated['nama_barang'] . '" berhasil diperbarui.');
    }

    /**
     * Hapus data merchandise event dan file gambarnya.
     */
    public function destroy(Merchandise $merchandise): RedirectResponse
    {
        $namaBarang = $merchandise->nama_barang;

        if ($merchandise->gambar && Storage::disk('public')->exists($merchandise->gambar)) {
            Storage::disk('public')->delete($merchandise->gambar);
        }

        $merchandise->delete();

        return redirect()
            ->route('merchandise.index')
            ->with('success', 'Data merchandise "' . $namaBarang . '" berhasil dihapus.');
    }

    /**
     * Export laporan seluruh data merchandise event ke format PDF.
     */
    public function exportPdf(Request $request): Response
    {
        $merchandises = Merchandise::query()->orderBy('id_barang')->get();

        $totalStok = (int) $merchandises->sum('stok');
        $totalNilai = (int) $merchandises->sum(fn (Merchandise $item) => $item->harga * $item->stok);
        $generatedAt = now()->timezone('Asia/Jakarta');

        $pdfData = $merchandises->map(function (Merchandise $item) {
            $imageDataUri = null;
            if ($item->gambar_path && is_file($item->gambar_path)) {
                $mime = mime_content_type($item->gambar_path) ?: 'image/png';
                $imageDataUri = 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($item->gambar_path));
            }

            return [
                'item' => $item,
                'imageDataUri' => $imageDataUri,
            ];
        });

        $pdf = Pdf::loadView('backend.merchandise.pdf', [
            'rows' => $pdfData,
            'totalProduk' => $merchandises->count(),
            'totalStok' => $totalStok,
            'totalNilai' => $totalNilai,
            'generatedAt' => $generatedAt,
        ])->setPaper('a4', 'landscape');

        $filename = 'laporan-merchandise-event-' . $generatedAt->format('Ymd-His') . '.pdf';

        if ($request->boolean('preview')) {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    /**
     * Validasi input form tambah dan edit merchandise.
     *
     * @return array<string, mixed>
     */
    private function validateMerchandise(
        Request $request,
        bool $isCreate,
        ?Merchandise $merchandise = null
    ): array {
        $idRule = Rule::unique('merchandises', 'id_barang');
        if ($merchandise !== null) {
            $idRule->ignore($merchandise->id);
        }

        $gambarRule = $isCreate
            ? ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
            : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

        return $request->validate(
            [
                'id_barang' => ['required', 'string', 'max:30', $idRule],
                'gambar' => $gambarRule,
                'nama_barang' => ['required', 'string', 'max:150'],
                'event_terkait' => ['required', 'string', 'max:150'],
                'harga' => ['required', 'integer', 'min:0'],
                'stok' => ['required', 'integer', 'min:0'],
                'kategori' => ['nullable', 'string', 'max:80'],
                'deskripsi' => ['nullable', 'string', 'max:2000'],
            ],
            [
                'id_barang.required' => 'ID Barang wajib diisi.',
                'id_barang.unique' => 'ID Barang sudah digunakan, silakan pakai kode lain.',
                'id_barang.max' => 'ID Barang maksimal 30 karakter.',
                'gambar.required' => 'Gambar produk wajib diunggah.',
                'gambar.image' => 'File yang diunggah harus berupa gambar.',
                'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
                'nama_barang.required' => 'Nama Barang wajib diisi.',
                'nama_barang.max' => 'Nama Barang maksimal 150 karakter.',
                'event_terkait.required' => 'Event Terkait wajib diisi.',
                'event_terkait.max' => 'Event Terkait maksimal 150 karakter.',
                'harga.required' => 'Harga wajib diisi.',
                'harga.integer' => 'Harga harus berupa angka bulat.',
                'harga.min' => 'Harga tidak boleh kurang dari 0.',
                'stok.required' => 'Stok wajib diisi.',
                'stok.integer' => 'Stok harus berupa angka bulat.',
                'stok.min' => 'Stok tidak boleh kurang dari 0.',
            ]
        );
    }

    /**
     * Generate saran ID Barang berikutnya (misal MRC-007).
     */
    private function generateNextIdBarang(): string
    {
        $lastNumber = Merchandise::query()
            ->pluck('id_barang')
            ->map(function (string $code) {
                if (preg_match('/(\d+)$/', $code, $matches)) {
                    return (int) $matches[1];
                }

                return 0;
            })
            ->max() ?? 0;

        return 'MRC-' . str_pad((string) ($lastNumber + 1), 3, '0', STR_PAD_LEFT);
    }
}
