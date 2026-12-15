<?php

namespace Database\Seeders;

use App\Models\Merchandise;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class MerchandiseSeeder extends Seeder
{
    /**
     * Seed sample merchandise event data beserta gambar PNG lokal.
     */
    public function run(): void
    {
        File::ensureDirectoryExists(public_path('images/merchandise'));

        $items = [
            [
                'id_barang' => 'MRC-001',
                'nama_barang' => 'Kaos Official UNPAM Tech Fest',
                'event_terkait' => 'UNPAM Tech Fest 2026',
                'harga' => 115000,
                'stok' => 45,
                'kategori' => 'Apparel',
                'deskripsi' => 'Kaos katun combed 24s edisi terbatas UNPAM Tech Fest 2026 dengan sablon plastisol premium.',
                'filename' => 'images/merchandise/kaos-tech-fest.png',
                'colors' => [[30, 64, 175], [59, 130, 246]],
                'label' => 'KAOS TECH FEST',
            ],
            [
                'id_barang' => 'MRC-002',
                'nama_barang' => 'Tote Bag Kanvas Sistem Informasi',
                'event_terkait' => 'Seminar Nasional Sistem Informasi',
                'harga' => 55000,
                'stok' => 80,
                'kategori' => 'Aksesoris',
                'deskripsi' => 'Tote bag kanvas tebal dilengkapi resleting dan saku dalam untuk laptop 14 inci.',
                'filename' => 'images/merchandise/totebag-si.png',
                'colors' => [[15, 118, 110], [20, 184, 166]],
                'label' => 'TOTE BAG SI',
            ],
            [
                'id_barang' => 'MRC-003',
                'nama_barang' => 'Tumbler Stainless Dies Natalis',
                'event_terkait' => 'Dies Natalis UNPAM ke-46',
                'harga' => 85000,
                'stok' => 30,
                'kategori' => 'Drinkware',
                'deskripsi' => 'Tumbler vacuum insulated 500ml menjaga suhu panas dan dingin hingga 12 jam.',
                'filename' => 'images/merchandise/tumbler-dies.png',
                'colors' => [[180, 83, 9], [245, 158, 11]],
                'label' => 'TUMBLER 500ML',
            ],
            [
                'id_barang' => 'MRC-004',
                'nama_barang' => 'Lanyard & ID Card Holder FILKOM',
                'event_terkait' => 'Expo Kewirausahaan FILKOM',
                'harga' => 25000,
                'stok' => 150,
                'kategori' => 'Aksesoris',
                'deskripsi' => 'Lanyard bahan tisu halus dua sisi lengkap dengan card holder kulit sintetis.',
                'filename' => 'images/merchandise/lanyard-filkom.png',
                'colors' => [[109, 40, 217], [139, 92, 246]],
                'label' => 'LANYARD FILKOM',
            ],
            [
                'id_barang' => 'MRC-005',
                'nama_barang' => 'Hoodie Exclusive Informatics Cup',
                'event_terkait' => 'Pamulang Informatics Cup',
                'harga' => 195000,
                'stok' => 8,
                'kategori' => 'Apparel',
                'deskripsi' => 'Hoodie fleece premium hangat dengan bordir logo Pamulang Informatics Cup di dada.',
                'filename' => 'images/merchandise/hoodie-cup.png',
                'colors' => [[190, 18, 60], [244, 63, 94]],
                'label' => 'HOODIE CUP',
            ],
            [
                'id_barang' => 'MRC-006',
                'nama_barang' => 'Notebook Hardcover & Pen Set',
                'event_terkait' => 'Seminar Nasional Sistem Informasi',
                'harga' => 45000,
                'stok' => 65,
                'kategori' => 'Stationery',
                'deskripsi' => 'Buku catatan A5 100 lembar kertas cream 80gsm beserta pulpen metal eksklusif.',
                'filename' => 'images/merchandise/notebook-set.png',
                'colors' => [[51, 65, 85], [100, 116, 139]],
                'label' => 'NOTEBOOK SET',
            ],
        ];

        foreach ($items as $item) {
            if (! is_file(public_path($item['filename']))) {
                $this->generatePlaceholderPng(
                    $item['filename'],
                    $item['id_barang'],
                    $item['label'],
                    $item['colors'][0],
                    $item['colors'][1]
                );
            }

            Merchandise::updateOrCreate(
                ['id_barang' => $item['id_barang']],
                [
                    'gambar' => $item['filename'],
                    'nama_barang' => $item['nama_barang'],
                    'event_terkait' => $item['event_terkait'],
                    'harga' => $item['harga'],
                    'stok' => $item['stok'],
                    'kategori' => $item['kategori'],
                    'deskripsi' => $item['deskripsi'],
                ]
            );
        }
    }

    /**
     * Buat gambar PNG sederhana via GD agar bisa tampil baik di web maupun DomPDF.
     */
    private function generatePlaceholderPng(string $relativePath, string $code, string $label, array $bgRgb, array $accentRgb): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            return;
        }

        $width = 600;
        $height = 420;
        $img = imagecreatetruecolor($width, $height);

        $bg = imagecolorallocate($img, $bgRgb[0], $bgRgb[1], $bgRgb[2]);
        $accent = imagecolorallocate($img, $accentRgb[0], $accentRgb[1], $accentRgb[2]);
        $white = imagecolorallocate($img, 255, 255, 255);
        $softWhite = imagecolorallocatealpha($img, 255, 255, 255, 95);

        imagefill($img, 0, 0, $bg);
        imagefilledellipse($img, 500, 90, 260, 260, $accent);
        imagefilledellipse($img, 100, 360, 220, 220, $softWhite);

        // Card frame
        imagerectangle($img, 28, 28, $width - 28, $height - 28, $white);

        // Center text
        $codeText = $code;
        $titleText = $label;
        $subText = 'MERCHANDISE EVENT UNPAM';

        imagestring($img, 5, (int) (($width - strlen($codeText) * 9) / 2), 145, $codeText, $white);
        imagestring($img, 5, (int) (($width - strlen($titleText) * 9) / 2), 195, $titleText, $white);
        imagestring($img, 3, (int) (($width - strlen($subText) * 7) / 2), 245, $subText, $white);

        $fullPath = public_path($relativePath);
        imagepng($img, $fullPath);
        imagedestroy($img);
    }
}
