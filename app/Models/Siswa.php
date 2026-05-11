<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Siswa extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'siswas';

    protected $fillable = [
        'nama',
        'nis',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function jadwalKetua()
    {
        return $this->hasMany(Jadwal::class, 'ketua_hari_id');
    }

    public function jadwalBawahan()
    {
        return $this->belongsToMany(Jadwal::class, 'jadwal_siswa', 'siswa_id', 'jadwal_id')
            ->withTimestamps();
    }
}
