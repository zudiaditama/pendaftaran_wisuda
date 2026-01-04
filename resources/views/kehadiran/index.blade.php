@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="text-center md:text-left">
        <h2 class="text-3xl font-black text-gray-800 tracking-tight">Riwayat Kehadiran</h2>
        <p class="text-gray-500 font-medium">Informasi kehadiran Anda saat acara wisuda.</p>
    </div>

    @if(!$pendaftaran || !$pendaftaran->qr_token)
    <div class="bg-amber-50 rounded-[2.5rem] p-8 border border-amber-100 flex flex-col items-center justify-center text-center">
        <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-4">
            <i class="fas fa-lock text-2xl"></i>
        </div>
        <h3 class="font-bold text-gray-800 text-lg">QR Code Belum Tersedia</h3>
        <p class="text-gray-500 max-w-md mt-2">QR Code untuk presensi akan muncul setelah pendaftaran Anda diverifikasi dan dijadwalkan.</p>
    </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- QR Codes Section -->
        <div class="lg:col-span-2 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- TIKET PESERTA -->
                <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-gray-100 flex flex-col items-center text-center group transition-all hover:border-emerald-200">
                    <div class="bg-emerald-50 text-emerald-600 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest mb-4">Mahasiswa</div>
                    <div class="p-4 bg-white border-4 border-[#0b3c39] rounded-[2.5rem] mb-6 shadow-2xl shadow-emerald-900/10">
                        {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->errorCorrection('H')->margin(3)->generate(route('verify.ticket', $pendaftaran->qr_token) . '?nim=' . $pendaftaran->nim . '&mhs=' . urlencode($pendaftaran->nama_mahasiswa)) !!}
                    </div>
                    <h4 class="font-black text-gray-800 text-sm tracking-tight mb-1">Tiket Wisudawan</h4>
                    <p class="font-mono text-[10px] text-gray-400 font-bold tracking-widest uppercase mb-4">{{ $pendaftaran->qr_token }}</p>
                    <p class="text-[10px] text-gray-500 font-medium px-4">Scan tiket ini di jalur masuk wisudawan.</p>
                </div>

                <!-- TIKET TAMU -->
                <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-gray-100 flex flex-col items-center text-center group transition-all hover:border-amber-200">
                    <div class="bg-amber-50 text-amber-600 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest mb-4">Wali/Tamu</div>
                    <div class="p-4 bg-white border-4 border-amber-500 rounded-[2.5rem] mb-6 shadow-2xl shadow-amber-500/10">
                        {!! SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->errorCorrection('H')->margin(3)->generate(route('verify.ticket', $pendaftaran->qr_token . '-GUEST') . '?nim=' . $pendaftaran->nim . '&mhs=' . urlencode($pendaftaran->nama_mahasiswa)) !!}
                    </div>
                    <h4 class="font-black text-gray-800 text-sm tracking-tight mb-1">Tiket Pendamping</h4>
                    <p class="font-mono text-[10px] text-gray-400 font-bold tracking-widest uppercase mb-4">{{ $pendaftaran->qr_token }}-GUEST</p>
                    <p class="text-[10px] text-gray-500 font-medium px-4">Scan tiket ini di jalur masuk tamu/wali.</p>
                </div>
            </div>
        </div>

        <!-- History Log (Modified to fit 3-col layout) -->
        <div class="lg:col-span-1">
            <h4 class="font-black text-gray-800 mb-6">Log Aktivitas</h4>
            <div class="space-y-4">
                @forelse($riwayat as $log)
                <div class="flex items-center gap-4 p-4 rounded-2xl bg-gray-50 border border-gray-100">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800 text-sm">Berhasil Presensi</p>
                        <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">{{ $log->waktu_hadir->format('d M Y, H:i') }} WIB</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-12">
                    <div class="w-12 h-12 bg-gray-50 text-gray-300 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-history"></i>
                    </div>
                    <p class="text-sm font-bold text-gray-400">Belum ada data presensi.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
