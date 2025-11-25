<?php

namespace App\Models;

use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penjualan extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_penjualan';
    protected $table = 'penjualan';
    protected $fillable = ['no_transaksi','customer','total','tunai'];

    public $timestamps = false;

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_penjualan','id_penjualan');
    }
}
