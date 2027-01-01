<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class KartuController extends Controller
{
    /** KTM digital (login). QR berisi signed URL verifikasi publik. */
    public function show(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('prodi');
        $verifyUrl = URL::signedRoute('verifikasi', ['mahasiswa' => $mahasiswa->id]);

        return view('mahasiswa.kartu', compact('mahasiswa', 'verifyUrl'));
    }

    /** Publik via QR. Hanya data minimum (NIM, nama, prodi). Mendukung JSON. */
    public function verify(Request $request, Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('prodi');

        if ($request->wantsJson()) {
            return response()->json([
                'valid' => true,
                'nim' => $mahasiswa->nim,
                'nama' => $mahasiswa->nama,
                'prodi' => $mahasiswa->prodi?->nama_prodi,
            ]);
        }

        return view('verifikasi', compact('mahasiswa'));
    }
}
