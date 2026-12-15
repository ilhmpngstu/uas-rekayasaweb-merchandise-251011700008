<?php

namespace App\Http\Controllers;

use App\Models\Merchandise;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Halaman depan publik (dapat diakses tanpa login) untuk menampilkan katalog merchandise event.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedEvent = trim((string) $request->query('event', ''));
        $selectedCategory = trim((string) $request->query('kategori', ''));

        $query = Merchandise::query()->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('id_barang', 'like', "%{$search}%")
                    ->orWhere('event_terkait', 'like', "%{$search}%");
            });
        }

        if ($selectedEvent !== '') {
            $query->where('event_terkait', $selectedEvent);
        }

        if ($selectedCategory !== '') {
            $query->where('kategori', $selectedCategory);
        }

        $merchandises = $query->paginate(9)->withQueryString();

        $events = Merchandise::query()
            ->select('event_terkait')
            ->distinct()
            ->orderBy('event_terkait')
            ->pluck('event_terkait');

        $categories = Merchandise::query()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $stats = [
            'total_produk' => Merchandise::count(),
            'total_event' => $events->count(),
            'total_stok' => (int) Merchandise::sum('stok'),
        ];

        return view('frontend.home', compact(
            'merchandises',
            'events',
            'categories',
            'stats',
            'search',
            'selectedEvent',
            'selectedCategory'
        ));
    }

    /**
     * Halaman detail produk merchandise publik.
     */
    public function show(Merchandise $merchandise): View
    {
        $related = Merchandise::query()
            ->where('event_terkait', $merchandise->event_terkait)
            ->where('id', '!=', $merchandise->id)
            ->latest()
            ->take(3)
            ->get();

        return view('frontend.show', compact('merchandise', 'related'));
    }
}
