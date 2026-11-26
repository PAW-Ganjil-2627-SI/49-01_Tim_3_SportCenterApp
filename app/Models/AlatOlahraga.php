<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AlatOlahraga extends Model
{
    public $timestamps = false;

    protected $table = 'alat_olahraga';

    protected $fillable = ['kode_alat', 'nama_alat', 'jenis_alat', 'kondisi', 'tarif_sewa'];

    public const KONDISI = ['Baik', 'Perlu Perbaikan'];

    public function pemesanan(): BelongsToMany
    {
        return $this->belongsToMany(Pemesanan::class, 'detail_penyewaan_alat', 'alat_olahraga_id', 'pemesanan_id')
            ->withPivot(['jumlah', 'tarif_saat_sewa', 'subtotal']);
    }
}
