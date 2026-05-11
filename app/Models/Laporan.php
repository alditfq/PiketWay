<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $fillable = ['tanggal', 'catatan', 'user_id', 'ketua_hari_id'];

    public function ketuaHari()
    {
        return $this->belongsTo(Siswa::class, 'ketua_hari_id');
    }

    public function absensis()
{
    return $this->hasMany(Absensi::class);
}
}
