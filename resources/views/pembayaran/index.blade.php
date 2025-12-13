@extends('layouts.app')

@section('content')
<h2 class="page-title mb-4">Pembayaran Wisuda</h2>

<div class="row">
    <div class="col-md-7">
        <div class="bg-white p-4 rounded shadow-sm border mb-4">
            <h5 class="mb-4 fw-bold"><i class="fas fa-info-circle me-2 text-muted"></i> Informasi Tagihan</h5>
            
            <div class="ps-4">
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Tagihan</div>
                    <div class="col-sm-8 fw-semibold">: Rp 50.000</div>
                </div>
                <div class="row mb-2">
                     <div class="col-sm-4 text-muted">Gelombang 1</div>
                    <div class="col-sm-8 fw-semibold">: Rp 100.000</div>
                </div>
                 <div class="row mb-4">
                     <div class="col-sm-4 text-muted">Baju Wisuda</div>
                    <div class="col-sm-8 fw-semibold">: Rp 120.000</div>
                </div>

                <div class="mb-2">
                    <button class="btn btn-dark px-4 btn-sm" style="background-color: #2c2c2c;">Aktifkan Pembayaran</button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="bg-white p-4 rounded shadow-sm border mb-4">
             <h5 class="mb-3 fw-bold">Petunjuk Pembayaran</h5>
             
             <div class="border rounded p-3 mb-4">
                 <p class="text-muted small mb-2">Berikut Langkah melakukan pembayaran</p>
                 <div class="d-flex gap-3 justify-content-end">
                     <span class="badge bg-light text-dark border">Finpay</span>
                     <span class="badge bg-light text-dark border">Shopeepay</span>
                 </div>
             </div>

             <form>
                <div class="mb-2">
                    <label class="form-label small text-muted fw-bold">Upload Bukti Pembayaran</label>
                    <div class="input-group">
                        <input type="file" class="form-control form-control-sm">
                        <button class="btn btn-dark btn-sm" type="button" style="background-color: #2c2c2c;">Upload</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
