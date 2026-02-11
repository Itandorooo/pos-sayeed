<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class PengeluaranBarang extends Model
{
    protected $guarded = ['id'];

    public static function nomorPengeluaran()
    {
        $maxId = self::max('id');
        $prefix = 'TRX-';
        $nomor = $prefix . date('dmy') . str_pad($maxId + 1, 5, '0', STR_PAD_LEFT);
        return $nomor;
    }

    public function items()
    {
        return $this->hasMany(ItemPengeluaranBarang::class, 'nomor_pengeluaran', 'nomor_pengeluaran');
    }

    public function getPengeluaranNumber(): string
    {
        return $this->nomor_pengeluaran;
    }
}
