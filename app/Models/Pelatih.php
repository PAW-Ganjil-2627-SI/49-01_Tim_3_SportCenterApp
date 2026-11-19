<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelatih extends Model
{
    protected $table = 'pelatihs';
    protected $fillable = ['nama_pelatih', 'nomor_lisensi', 'status_lisensi'];
}
