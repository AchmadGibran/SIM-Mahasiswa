<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /** Endpoint command palette (Ctrl/Cmd + K). */
    public function __invoke(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }
        $like = '%'.addcslashes($q, '%_\\').'%';

        $mhs = Mahasiswa::with('prodi:id,kode_prodi')->cari($q)->limit(6)->get()
            ->map(fn ($m) => [
                'type' => 'Mahasiswa', 'icon' => 'bi-person-badge',
                'title' => $m->nama, 'sub' => $m->nim.' · '.($m->prodi?->kode_prodi ?? '-'),
                'url' => route('mahasiswa.show', $m),
            ]);

        $prodi = Prodi::where('nama_prodi', 'like', $like)->orWhere('kode_prodi', 'like', $like)
            ->limit(3)->get()
            ->map(fn ($p) => [
                'type' => 'Prodi', 'icon' => 'bi-journal-bookmark',
                'title' => $p->nama_prodi, 'sub' => $p->kode_prodi,
                'url' => route('prodi.show', $p),
            ]);

        return response()->json($mhs->concat($prodi)->values());
    }
}
