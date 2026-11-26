<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lapangan extends Model
{
    protected $table = 'lapangan';

    protected $primaryKey = 'id_lapangan';

    protected $fillable = [
        'nama_lapangan',
        'jenis_permukaan',
        'ukuran',
        'status_lapangan',
        'gambar',
    ];

    public const STATUS = ['Baik', 'Perbaikan'];

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'id_lapangan', 'id_lapangan');
    }
}
