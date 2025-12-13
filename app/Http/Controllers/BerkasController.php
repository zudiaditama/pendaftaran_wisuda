<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BerkasPersyaratan;
use Illuminate\Support\Facades\Auth;

class BerkasController extends Controller
{
    public function index()
    {
        return view('berkas.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto_formal' => 'nullable|image|max:2048',
            'foto_bebas' => 'nullable|image|max:2048',
            'surat_pernyataan' => 'nullable|mimes:pdf|max:4096',
            'transkip_nilai' => 'nullable|mimes:pdf|max:4096',
            'krs_terpenuhi' => 'nullable|mimes:pdf|max:4096',
        ]);

        // ambil pendaftaran user
        $pendaftaran = Auth::user()->pendaftaran;

        $berkas = BerkasPersyaratan::firstOrCreate([
            'pendaftaran_id' => $pendaftaran->id
        ]);

        foreach ([
            'foto_formal',
            'foto_bebas',
            'surat_pernyataan',
            'transkip_nilai',
            'krs_terpenuhi'
        ] as $file) 
        {
            if ($request->hasFile($file)) {
                $berkas->$file = $request->file($file)->store('berkas', 'public');
            }
        }

        $berkas->save();

        return back()->with('success', 'Berkas berhasil diupload King 👑');
    }
}
