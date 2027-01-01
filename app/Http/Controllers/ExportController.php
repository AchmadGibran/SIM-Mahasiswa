<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    /** Ekspor CSV (buka di Excel), mengikuti search & filter prodi. */
    public function mahasiswa(Request $request): StreamedResponse
    {
        $query = Mahasiswa::with('prodi')
            ->cari($request->input('search'), $request->input('prodi_id'))
            ->orderBy('nim');

        // Cegah CSV/formula injection di Excel
        $safe = fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'".$v : $v;

        return response()->streamDownload(function () use ($query, $safe) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['NIM', 'Nama', 'Jenis Kelamin', 'Tanggal Lahir', 'Prodi', 'Telepon', 'Email', 'Alamat'], ',', '"', '\\');

            $query->chunk(500, function ($rows) use ($out, $safe) {
                foreach ($rows as $m) {
                    fputcsv($out, array_map($safe, [
                        $m->nim, $m->nama, $m->jenis_kelamin,
                        $m->tanggal_lahir?->format('Y-m-d'),
                        $m->prodi?->nama_prodi, $m->telepon, $m->email, $m->alamat,
                    ]), ',', '"', '\\');
                }
            });

            fclose($out);
        }, 'data-mahasiswa-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
