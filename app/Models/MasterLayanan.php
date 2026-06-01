<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterLayanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_layanan',
        'harga',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class, 'layanan_id');
    }
}
