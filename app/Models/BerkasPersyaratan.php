<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BerkasPersyaratan extends Model
{
    protected $table = 'berkas_persyaratan';

    protected $fillable = [
        'pendaftaran_id',
        'foto_formal',
        'foto_bebas',
        'surat_pernyataan',
        'transkip_nilai',
        'krs_terpenuhi' 
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }
}
