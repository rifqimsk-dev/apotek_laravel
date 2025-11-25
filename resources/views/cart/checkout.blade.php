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
                    <form action="{{ route('checkout.process') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Nama Customer</label>
                            <input type="text" name="customer" class="form-control @error('customer') is-invalid @enderror">
                            @error('customer')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <h4>Ringkasan Belanja</h4>

                        <table class="table table-bordered">
                            <tr>
                                <th>Obat</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>

                            @php $total = 0; @endphp

                            @foreach ($cart as $c)
                                @php 
                                    $sub = $c['harga'] * $c['qty'];
                                    $total += $sub;
                                @endphp

                                <tr>
                                    <td>{{ $c['nama'] }}</td>
                                    <td>Rp {{ number_format($c['harga']) }}</td>
                                    <td>{{ $c['qty'] }}</td>
                                    <td>Rp {{ number_format($sub) }}</td>
                                </tr>
                            @endforeach

                            <tr>
                                <th colspan="3">TOTAL</th>
                                <th>Rp {{ number_format($total) }}</th>
                            </tr>
                        </table>

                        {{-- <button class="btn bg-gradient-info"><i class="fa fa-check-circle"></i> Proses Checkout</button> --}}
                        <button type="submit" id="btnSubmit" class="btn bg-gradient-info">
                            <span id="btnSave">
                                <i class="fa fa-check-circle"></i> 
                            </span>
                            <span id="btnSpinner" class="d-none">
                                <i class="fas fa-spinner fa-spin"></i> 
                            </span>
                            <span id="btnText">Proses</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection