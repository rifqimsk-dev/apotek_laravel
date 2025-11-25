<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaksi extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_transaksi';
    protected $table = 'transaksi';
    protected $fillable = ['id_penjualan','id_obat','jumlah','harga_akhir','sub_total'];

    public $timestamps = false;

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan','id_penjualan');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat','id_obat');
    }
}
