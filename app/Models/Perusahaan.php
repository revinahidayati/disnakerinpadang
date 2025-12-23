<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    protected $table = 'perusahaan';
    public $timestamps = false;
    protected $primaryKey = 'id_perusahaan';

    protected $fillable = [
    'nama', 'alamat', 'kecamatan', 'kelurahan',
    'sektor_usaha', 'status_perusahaan', 'total_workers',
    'wni_pria', 'wni_wanita', 'wna_pria', 'wna_wanita',
    'wni_sd', 'wni_smp', 'wni_smu', 'wni_d3', 'wni_s1', 'wni_s2', 'wni_s3',
    'wna_sd', 'wna_smp', 'wna_smu', 'wna_d3', 'wna_s1', 'wna_s2', 'wna_s3'];
}
