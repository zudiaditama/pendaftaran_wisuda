@extends('layouts.app')

@section('content')
<h2 class="mb-4" style="color: var(--main-text-color);">Upload Dokumen</h2>

<form action="{{ route('berkas.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row mb-4">
        <div class="col-md-6 mb-3 mb-md-0">
            <h6 class="mb-3">
                 <i class="fas fa-circle me-2" style="font-size: 8px; color: #ccc;"></i> Foto Formal
            </h6>
            <div class="card border-0 shadow-sm" style="min-height: 250px; background-color: white;">
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    <div class="mb-3 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; background-color: #f0f0f0; border-radius: 50%;">
                         <i class="fas fa-user fa-3x" style="color: #ccc;"></i>
                    </div>
                    <input type="file" name="foto_formal" class="d-none" id="foto_formal_input">
                    <button type="button" class="btn btn-dark btn-sm px-4" style="border-radius: 4px; background-color: #333;" onclick="document.getElementById('foto_formal_input').click()">Upload</button>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <h6 class="mb-3">
                <i class="fas fa-circle me-2" style="font-size: 8px; color: #ccc;"></i> Foto Bebas
            </h6>
            <div class="card border-0 shadow-sm" style="min-height: 250px; background-color: white;">
                 <div class="card-body d-flex flex-column align-items-center justify-content-center">
                     <div class="mb-3 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; background-color: #f0f0f0; border-radius: 50%;">
                         <i class="fas fa-user fa-3x" style="color: #ccc;"></i>
                    </div>
                    <input type="file" name="foto_bebas" class="d-none" id="foto_bebas_input">
                    <button type="button" class="btn btn-dark btn-sm px-4" style="border-radius: 4px; background-color: #333;" onclick="document.getElementById('foto_bebas_input').click()">Upload</button>
                </div>
            </div>
        </div>
    </div>

    <h5 class="mb-3">Lengkapi Berkas</h5>
    <div class="card border-0 shadow-sm p-4" style="background-color: white;">
        
        @if(session('success'))
            <div class="alert alert-success mb-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-3 row align-items-center">
            <label for="surat_pernyataan" class="col-sm-3 col-form-label" style="font-weight: 500; font-size: 0.9rem;">Upload Surat Pernyataan</label>
            <div class="col-sm-9">
                <div class="input-group">
                    <input type="file" class="form-control" name="surat_pernyataan" id="surat_pernyataan" style="border-radius: 0;">
                </div>
            </div>
        </div>
        <div class="mb-3 row align-items-center">
            <label for="transkrip_nilai" class="col-sm-3 col-form-label" style="font-weight: 500; font-size: 0.9rem;">Upload Transkrip Nilai</label>
            <div class="col-sm-9">
                <div class="input-group">
                    <input type="file" class="form-control" name="transkip_nilai" id="transkrip_nilai" style="border-radius: 0;">
                </div>
            </div>
        </div>
        <div class="mb-3 row align-items-center">
            <label for="krs_terpenuhi" class="col-sm-3 col-form-label" style="font-weight: 500; font-size: 0.9rem;">Upload PPTX Skripsi</label>
            <div class="col-sm-9">
                 <div class="input-group">
                    <input type="file" class="form-control" name="krs_terpenuhi" id="krs_terpenuhi" style="border-radius: 0;">
                </div>
            </div>
        </div>
        
        <div class="text-end mt-4">
            <button type="submit" class="btn btn-primary" style="background-color: var(--primary-green); border-color: var(--primary-green);">Simpan Semua</button>
        </div>
    </div>
</form>
@endsection
