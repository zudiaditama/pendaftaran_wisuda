@extends('layouts.app')

@section('content')
<h2 class="mb-4" style="color: var(--main-text-color);">Upload Dokumen</h2>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card p-4">
    <form action="{{ route('berkas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row text-center mb-5">
            <div class="col-md-6">
                <h5 class="mb-3">Foto Formal</h5>
                <input type="file" name="foto_formal" class="form-control mb-3">
            </div>

            <div class="col-md-6">
                <h5 class="mb-3">Foto Bebas</h5>
                <input type="file" name="foto_bebas" class="form-control mb-3">
            </div>
        </div>

        <h5 class="mb-4">Lengkapi Berkas</h5>

        <div class="mb-3">
            <label>Surat Pernyataan (PDF)</label>
            <input type="file" name="surat_pernyataan" class="form-control">
        </div>

        <div class="mb-3">
            <label>Transkip Nilai (PDF)</label>
            <input type="file" name="transkip_nilai" class="form-control">
        </div>

        <div class="mb-3">
            <label>KRS Terpenuhi (PDF)</label>
            <input type="file" name="krs_terpenuhi" class="form-control">
        </div>

        <button class="btn btn-dark mt-3 w-100" style="border-radius:0;">Submit</button>
    </form>
</div>
@endsection
