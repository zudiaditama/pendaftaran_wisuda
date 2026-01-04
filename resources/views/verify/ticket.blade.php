<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Tiket Wisuda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f0fdf4; }
        .ticket-bg { background: linear-gradient(135deg, #0b3c39 0%, #065f46 100%); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-emerald-100">
        <!-- Status Header -->
        <div class="{{ $isGuest ? 'bg-amber-500' : 'ticket-bg' }} p-8 text-center relative">
            <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4 backdrop-blur-md">
                <i class="fas {{ $isGuest ? 'fa-users' : 'fa-check-circle' }} text-white text-3xl"></i>
            </div>
            <h1 class="text-white font-extrabold text-xl uppercase tracking-widest">{{ $isGuest ? 'Tiket Tamu' : 'Tiket Peserta' }}</h1>
            <p class="text-white/80 text-[10px] font-medium uppercase tracking-tighter mt-1">{{ $isGuest ? 'Undangan Wali Mahasiswa' : 'Wisudawan Terverifikasi' }}</p>
            
            <!-- Decorative Cutouts -->
            <div class="absolute -bottom-4 -left-4 w-8 h-8 bg-[#f0fdf4] rounded-full"></div>
            <div class="absolute -bottom-4 -right-4 w-8 h-8 bg-[#f0fdf4] rounded-full"></div>
        </div>

        <div class="p-8 pt-10">
            <div class="flex flex-col items-center text-center space-y-6">
                <!-- Avatar/Icon -->
                <div class="w-24 h-24 bg-emerald-50 rounded-[2rem] flex items-center justify-center border-2 border-emerald-100 shadow-inner">
                    <i class="fas fa-user-graduate text-4xl text-[#0b3c39]"></i>
                </div>

                <div>
                    <h2 class="text-2xl font-black text-gray-800 tracking-tight capitalize">{{ strtolower($pendaftaran->nama_mahasiswa) }}</h2>
                    <p class="text-emerald-600 font-bold text-sm">{{ $pendaftaran->nim }}</p>
                </div>

                <div class="w-full space-y-3 py-6 border-y border-dashed border-gray-200">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-400 font-bold uppercase text-[10px] tracking-widest">Program Studi</span>
                        <span class="text-gray-800 font-bold italic">{{ $pendaftaran->program_studi }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-400 font-bold uppercase text-[10px] tracking-widest">Fakultas</span>
                        <span class="text-gray-800 font-bold">{{ $pendaftaran->fakultas ?? 'Fakultas Teknik' }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-400 font-bold uppercase text-[10px] tracking-widest">Status Pembayaran</span>
                        <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full font-black text-[10px] uppercase tracking-widest">Lunas</span>
                    </div>
                </div>

                <div class="w-full p-4 bg-gray-50 rounded-2xl border border-gray-100">
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-1">Token Keamanan</p>
                    <p class="text-xs font-mono font-bold text-gray-600 tracking-wider">{{ $pendaftaran->qr_token }}</p>
                </div>
            </div>
            
            <p class="text-[9px] text-center text-gray-400 font-medium leading-relaxed mt-10">
                Tiket ini dibuat secara otomatis oleh sistem. <br>
                Digenerate pada: {{ $pendaftaran->qr_generated_at ? \Carbon\Carbon::parse($pendaftaran->qr_generated_at)->format('d M Y H:i') : now()->format('d M Y H:i') }}
            </p>
        </div>
        
        <!-- Bottom Seal -->
        <div class="h-3 bg-emerald-500 w-full"></div>
    </div>
</body>
</html>
