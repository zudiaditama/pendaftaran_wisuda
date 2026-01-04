@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-12 space-y-12">
    <div class="text-center mb-4">
        <h2 class="text-3xl font-black text-gray-800 tracking-tight">TIKET RESMI WISUDA</h2>
        <p class="text-gray-500 font-bold text-xs uppercase tracking-[0.3em] mt-2">Harap simpan dan tunjukkan saat memasuki area acara</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <!-- TIKET MAHASISWA -->
        <div class="bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-gray-100 relative group transition-all hover:scale-[1.02]">
            <div class="h-4 bg-[#0b3c39] w-full"></div>
            <div class="p-10 text-center">
                <div class="mb-6">
                    <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mx-auto mb-4 text-[#0b3c39]">
                        <i class="fas fa-user-graduate text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-800 tracking-tight">TIKET PESERTA</h3>
                    <p class="text-gray-400 font-bold text-[9px] uppercase tracking-widest mt-1 italic">(Khusus Mahasiswa)</p>
                </div>

                <div class="bg-gray-50 p-6 rounded-[2.5rem] mb-8 border-2 border-dashed border-gray-200 relative">
                    <div class="bg-white p-4 rounded-3xl shadow-inner inline-block">
                        {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->errorCorrection('H')->margin(3)->generate(route('verify.ticket', $pendaftaran->qr_token) . '?nim=' . $pendaftaran->nim . '&mhs=' . urlencode($pendaftaran->nama_mahasiswa) . '&prodi=' . urlencode($pendaftaran->program_studi) . '&fcl=' . urlencode($pendaftaran->fakultas ?? 'Teknik')) !!}
                    </div>
                    <div class="absolute -left-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-[#f8fafc] rounded-full border-r border-gray-100"></div>
                    <div class="absolute -right-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-[#f8fafc] rounded-full border-l border-gray-100"></div>
                </div>

                <div class="space-y-4 text-left px-2">
                    <div class="border-b border-gray-50 pb-3">
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Nama Lengkap</p>
                        <p class="font-bold text-gray-800 text-sm truncate">{{ $pendaftaran->nama_mahasiswa }}</p>
                    </div>
                    <div class="flex justify-between">
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">NIM</p>
                            <p class="font-bold text-gray-800 text-sm">{{ $pendaftaran->nim }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Sektor</p>
                            <p class="font-bold text-[#0b3c39] text-sm">PESERTA</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TIKET TAMU -->
        <div class="bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-gray-100 relative group transition-all hover:scale-[1.02]">
            <div class="h-4 bg-amber-500 w-full"></div>
            <div class="p-10 text-center">
                <div class="mb-6">
                    <div class="w-16 h-16 bg-amber-50 rounded-2xl flex items-center justify-center mx-auto mb-4 text-amber-600">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-800 tracking-tight">TIKET TAMU</h3>
                    <p class="text-gray-400 font-bold text-[9px] uppercase tracking-widest mt-1 italic">(Wali/Pendamping)</p>
                <div class="bg-gray-50 p-6 rounded-[2.5rem] mb-8 border-2 border-dashed border-gray-200 relative">
                    <div class="bg-white p-4 rounded-3xl shadow-inner inline-block">
                        {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->errorCorrection('H')->margin(3)->generate(route('verify.ticket', $pendaftaran->qr_token . '-GUEST') . '?nim=' . $pendaftaran->nim . '&mhs=' . urlencode($pendaftaran->nama_mahasiswa) . '&prodi=' . urlencode($pendaftaran->program_studi) . '&fcl=' . urlencode($pendaftaran->fakultas ?? 'Teknik')) !!}
                    </div>
                    <div class="absolute -left-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-[#f8fafc] rounded-full border-r border-gray-100"></div>
                    <div class="absolute -right-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-[#f8fafc] rounded-full border-l border-gray-100"></div>
                </div>

                <div class="space-y-4 text-left px-2">
                    <div class="border-b border-gray-50 pb-3">
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Nama Mahasiswa</p>
                        <p class="font-bold text-gray-800 text-sm truncate">{{ $pendaftaran->nama_mahasiswa }}</p>
                    </div>
                    <div class="flex justify-between">
                        <div>
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Kuota</p>
                            <p class="font-bold text-gray-800 text-sm">2 Orang</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Sektor</p>
                            <p class="font-bold text-amber-600 text-sm">{{ $pendaftaran->sektor_kursi ?? 'UMUM' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-center pt-8">
        <button onclick="window.print()" class="px-12 py-5 bg-[#0b3c39] text-white rounded-[2rem] font-black text-xs uppercase tracking-widest shadow-2xl shadow-emerald-900/40 hover:scale-105 transition-all flex items-center gap-4">
            <i class="fas fa-print text-lg"></i> CETAK SEMUA TIKET (A4)
        </button>
    </div>
</div>

<style>
@media print {
    body { background: white; }
    aside, header, button { display: none !important; }
    .max-w-4xl { max-width: 100%; width: 100%; margin: 0; padding: 0; }
    main { margin-left: 0 !important; }
    .grid { display: block; }
    .bg-white { shadow: none; border: 1px solid #eee; margin-bottom: 30px; page-break-inside: avoid; }
}
</style>
@endsection
