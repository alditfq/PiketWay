<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityHelper
{
    public static function log($aksi, $deskripsi = null)
    {
        ActivityLog::create([
            'user_id'   => Auth::id(),
            'aksi'      => $aksi,
            'deskripsi' => $deskripsi,
        ]);
    }
}