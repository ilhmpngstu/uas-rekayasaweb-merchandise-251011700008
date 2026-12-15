<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Merchandise extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_barang',
        'gambar',
        'nama_barang',
        'event_terkait',
        'harga',
        'stok',
        'kategori',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'stok' => 'integer',
        ];
    }

    /**
     * URL publik untuk file gambar merchandise.
     */
    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://')) {
            return $this->gambar;
        }

        return asset('storage/' . ltrim($this->gambar, '/'));
    }

    /**
     * Path absolut file gambar di storage untuk kebutuhan render PDF.
     */
    public function getGambarPathAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        $disk = Storage::disk('public');

        return $disk->exists($this->gambar) ? $disk->path($this->gambar) : null;
    }

    /**
     * Format harga ke Rupiah.
     */
    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
