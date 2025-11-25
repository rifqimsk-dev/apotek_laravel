@extends('layout.main')
@section('content')


<div class="content-wrapper px-3">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Transaksi</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card card-default">

                <div class="card-header">
                    <h3 class="card-title">Checkout</h3>
                </div>

                <div class="card-body">
                    <h3>Checkout Sukses!</h3>
                    <p>Kode Transaksi: <strong>{{ $penjualan->no_transaksi }}</strong></p>
                    <p>Nama Customer: <strong>{{ $penjualan->customer }}</strong></p>

                    <h4>Detail Pembelian</h4>

                    <table class="table table-bordered">
                        <tr>
                            <th>Nama Obat</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>

                        @foreach ($penjualan->transaksi as $d)
                            <tr>
                                <td>{{ $d->obat->nama }}</td>
                                <td>Rp {{ number_format($d->harga_akhir) }}</td>
                                <td>{{ $d->jumlah }}</td>
                                <td>Rp {{ number_format($d->sub_total) }}</td>
                            </tr>
                        @endforeach

                        <tr>
                            <th colspan="3">TOTAL</th>
                            <th>Rp {{ number_format($penjualan->total) }}</th>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection