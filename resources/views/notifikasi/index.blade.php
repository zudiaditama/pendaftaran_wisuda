@extends('layouts.app')

@section('content')
<h2 class="page-title mb-4">Notifikasi</h2>

<div class="bg-white rounded shadow-sm border p-4">
    <div class="accordion accordion-flush" id="notifikasiAccordion">
        
        <div class="accordion-item border-bottom">
            <h2 class="accordion-header" id="headingOne">
                <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                    Jadwal Wisuda
                </button>
            </h2>
            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#notifikasiAccordion">
                <div class="accordion-body text-muted small">
                    Pemberitahuan wajib upacara gladi resik pada tanggal 19 Desember 2025.
                </div>
            </div>
        </div>

        <div class="accordion-item border-bottom">
            <h2 class="accordion-header" id="headingTwo">
                <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    Dokumen Gagal Di Upload
                </button>
            </h2>
            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#notifikasiAccordion">
                <div class="accordion-body text-muted small">
                    Berkas anda rusak atau tidak sesuai format. Silakan upload ulang.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header" id="headingThree">
                <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    Jadwal Ambil Ijazah
                </button>
            </h2>
            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#notifikasiAccordion">
                <div class="accordion-body text-muted small">
                    Jadwal ambil ijazah: Senin, 15 Agustus 2025.
                </div>
            </div>
        </div>

    </div>
</div>
@endsection