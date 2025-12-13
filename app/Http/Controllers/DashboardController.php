<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    
    public function dashboard()
    {
        return view('dashboard.index');
    }

    
    public function pendaftaran()
    {
        return view('pendaftaran.index');
    }

    
    public function upload()
    {
        return view('berkas.index');
    }

    
    public function pembayaran()
    {
        return view('pembayaran.index');
    }

    
    public function notifikasi()
    {
        return view('notifikasi.index');
    }

   
    public function pengumuman()
    {
        return view('pengumuman.index');    
    }
}