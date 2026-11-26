<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    protected $fillable = [
        'pelanggan_id', 'id_lapangan', 'pelatih_id', 'tanggal', 'jam_mulai',
        'jam_selesai', 'status', 'biaya_lapangan', 'biaya_pelatih',
        'total_biaya', 'catatan',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public const STATUS = ['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function lapangan(): BelongsTo
    {
        return $this->belongsTo(Lapangan::class, 'id_lapangan', 'id_lapangan');
    }

    public function pelatih(): BelongsTo
    {
        return $this->belongsTo(Pelatih::class, 'pelatih_id');
    }

    public function alat(): BelongsToMany
    {
        return $this->belongsToMany(AlatOlahraga::class, 'detail_penyewaan_alat', 'pemesanan_id', 'alat_olahraga_id')
            ->withPivot(['jumlah', 'tarif_saat_sewa', 'subtotal']);
    }
}
