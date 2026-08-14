<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingPengumuman extends Model
{
    use HasFactory;

    // Masukkan nama tabel setting pengumuman yang ada di database kamu
    protected $table = 'setting_pengumumans'; 
}