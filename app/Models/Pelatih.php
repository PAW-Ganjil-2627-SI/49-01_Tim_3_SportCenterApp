<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelatih extends Model
{
    protected $table = 'pelatihs';

    protected $fillable = ['nama_pelatih', 'nomor_lisensi', 'status_lisensi'];

    public const STATUS_LISENSI = ['Aktif', 'Expired'];

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'pelatih_id');
    }
}
