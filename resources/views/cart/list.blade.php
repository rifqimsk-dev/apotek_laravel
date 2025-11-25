<table class="table table-hover" style="font-size: 13px">

    @php $grandtotal = 0; @endphp

    @foreach($cart as $item)
        @php 
            $total = $item['harga'] * $item['qty']; 
            $grandtotal += $total;
        @endphp

        <tr>
            <td>{{ $item['nama'] }}</td>

            <td>Rp {{ number_format($item['harga']) }}</td>

            <td width="200">
                <div class="input-group">
                    <button class="btn btn-secondary rounded-0 btn-sm qty-minus" data-id="{{ $item['id'] }}">−</button>

                    <input type="number" class="form-control rounded-0 form-control-sm text-center qty-input"
                        value="{{ $item['qty'] }}" min="1" data-id="{{ $item['id'] }}" readonly>

                    <button class="btn btn-secondary rounded-0 btn-sm qty-plus" data-id="{{ $item['id'] }}">+</button>
                </div>
            </td>

            <td>Rp {{ number_format($total) }}</td>

            <td>
                <button class="btn btn-outline-danger rounded-circle btn-sm delete-item" data-id="{{ $item['id'] }}">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>
    @endforeach

    <tr>
        <th colspan="3">Grand Total</th>
        <th colspan="2">Rp {{ number_format($grandtotal) }}</th>
    </tr>

</table>
