<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = [
        'nama',
        'telepon',
        'email',
        'level_member',
        'status',
    ];

    public const LEVEL = ['Basic', 'Gold', 'VIP'];

    public const STATUS = ['Aktif', 'Tidak Aktif'];

    public function pemesanan(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'pelanggan_id');
    }
}
