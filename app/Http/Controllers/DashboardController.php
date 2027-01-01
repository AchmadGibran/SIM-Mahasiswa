<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $cs = $now->copy()->startOfYear();
        $ce = $now->copy()->endOfYear();
        $ps = $now->copy()->subYear()->startOfYear();
        $pe = $now->copy()->subYear()->endOfYear();

        $persen = fn ($cur, $prev) => $prev > 0 ? (($cur - $prev) / $prev) * 100 : ($cur > 0 ? 100 : 0);

        $totalMahasiswa = Mahasiswa::count();
        $totalProdi = Prodi::count();
        $persenMhs = $persen(
            Mahasiswa::whereBetween('created_at', [$cs, $ce])->count(),
            Mahasiswa::whereBetween('created_at', [$ps, $pe])->count()
        );

        // FIX N+1: sebelumnya 2 query per prodi, sekarang 1 query total
        $listProdi = Prodi::withCount([
            'mahasiswas',
            'mahasiswas as tahun_ini_count' => fn ($q) => $q->whereBetween('created_at', [$cs, $ce]),
            'mahasiswas as tahun_lalu_count' => fn ($q) => $q->whereBetween('created_at', [$ps, $pe]),
        ])->get();

        $prodiStats = $listProdi->map(fn ($p) => [
            'nama' => $p->nama_prodi,
            'kode' => $p->kode_prodi,
            'total' => $p->mahasiswas_count,
            'persen' => $persen($p->tahun_ini_count, $p->tahun_lalu_count),
        ])->all();

        $gender = Mahasiswa::selectRaw('jenis_kelamin, COUNT(*) as total')->groupBy('jenis_kelamin')->pluck('total', 'jenis_kelamin');
        $totalLakiLaki = (int) ($gender['Laki-laki'] ?? 0);
        $totalPerempuan = (int) ($gender['Perempuan'] ?? 0);

        // Tren bulanan tahun ini (portable MySQL/SQLite)
        $perBulan = Mahasiswa::whereBetween('created_at', [$cs, $ce])->get(['created_at'])
            ->countBy(fn ($m) => $m->created_at->month);
        $trenBulanan = collect(range(1, 12))->map(fn ($b) => (int) ($perBulan[$b] ?? 0))->all();

        $aktivitasTerbaru = auth()->user()->isAdmin()
            ? ActivityLog::with('user')->latest()->take(5)->get()
            : collect();

        return view('dashboard', [
            'totalMahasiswa' => $totalMahasiswa,
            'totalProdi' => $totalProdi,
            'persenMhs' => $persenMhs,
            'prodiStats' => $prodiStats,
            'totalLakiLaki' => $totalLakiLaki,
            'totalPerempuan' => $totalPerempuan,
            'mahasiswaTerbaru' => Mahasiswa::with('prodi')->latest()->take(5)->get(),
            'mahasiswaPerProdi' => $listProdi->sortByDesc('mahasiswas_count'),
            'trenBulanan' => $trenBulanan,
            'aktivitasTerbaru' => $aktivitasTerbaru,
        ]);
    }
}
