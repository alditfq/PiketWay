<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $fillable = ['hari', 'ketua_hari_id'];


    public function ketuaHari()
    {
        return $this->belongsTo(Siswa::class, 'ketua_hari_id');
    }

    public function siswaBawahan()
    {
        return $this->belongsToMany(Siswa::class, 'jadwal_siswa', 'jadwal_id', 'siswa_id')->withTimestamps();
    }
}
