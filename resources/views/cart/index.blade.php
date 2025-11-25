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
                    <h3 class="card-title">Transaksi Baru</h3>
                </div>

                <div class="card-body">
                    @if (session('error'))
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h5><i class="icon fas fa-exclamation-triangle"></i> Peringatan!</h5>
                            {{ session('error') }}
                    </div>
                    @endif
                    <!-- FORM TAMBAH KE CART -->
                    <form id="addCartForm">
                        @csrf
                        <div class="row">

                            <div class="form-group col-md-4">
                                <label>List Obat</label>
                                <select name="id_obat" class="form-control select2" id="select-obat"></select>
                            </div>

                            <div class="form-group col-md-4">
                                <label>Harga</label>
                                <select name="jenis_harga" class="form-control">
                                    <option value="eceran">Eceran</option>
                                    <option value="medis">Medis</option>
                                </select>
                            </div>

                            <div class="form-group col-md-2">
                                <label>QTY</label>
                                <div class="input-group">

                                    <button type="button" class="btn btn-secondary rounded-0 add-qty-minus">−</button>

                                    <input type="number" name="qty" class="form-control rounded-0 text-center add-qty-input"
                                           value="1" min="1">

                                    <button type="button" class="btn btn-secondary rounded-0 add-qty-plus">+</button>
                                </div>
                            </div>

                            <div class="form-group col-md-2">
                                <label>&nbsp;</label>
                                <button class="btn btn-outline-secondary d-block w-100">
                                    <span class="fa fa-arrow-right"></span>
                                </button>
                            </div>

                        </div>
                    </form>

                    <br>

                    <!-- CART -->
                    <div id="cartArea">
                        @include('cart.list')
                    </div>
                    <a href="{{ route('checkout.form') }}" class="btn bg-gradient-info"><span class="fa fa-arrow-right"></span> Checkout</a>
                </div>

            </div>
        </div>
    </section>
</div>

@push('scripts')
    <script>

        /* ============================
        TAMBAH ITEM QTY (FORM ATAS)
        ============================ */
        $(document).on('click', '.add-qty-plus', function(){
            let inp = $('.add-qty-input');
            inp.val(parseInt(inp.val()) + 1);
        });

        $(document).on('click', '.add-qty-minus', function(){
            let inp = $('.add-qty-input');
            let v = parseInt(inp.val()) - 1;
            if (v >= 1) inp.val(v);
        });


        /* ============================
        AJAX: TAMBAH CART
        ============================ */
        $('#addCartForm').submit(function(e){
            e.preventDefault();

            $.ajax({
                url: "{{ route('cart.add') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(){
                    loadCart();
                }
            });
        });


        /* ============================
        AJAX: UPDATE QTY
        ============================ */
        function updateQty(id, qty){
            $.ajax({
                url: "{{ route('cart.update') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    qty: qty
                },
                success: function(){
                    loadCart();
                }
            });
        }

        $(document).on('click', '.qty-plus', function(){
            let id = $(this).data('id');
            let inp = $(this).siblings('.qty-input');
            let qty = parseInt(inp.val()) + 1;
            inp.val(qty);
            updateQty(id, qty);
        });

        $(document).on('click', '.qty-minus', function(){
            let id = $(this).data('id');
            let inp = $(this).siblings('.qty-input');
            let qty = parseInt(inp.val()) - 1;
            if (qty < 1) return;
            inp.val(qty);
            updateQty(id, qty);
        });


        /* ============================
        AJAX: DELETE ITEM
        ============================ */
        $(document).on('click', '.delete-item', function(){
            let id = $(this).data('id');

            $.ajax({
                url: "{{ route('cart.delete') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    _method: "DELETE",
                    id: id
                },
                success: function(){
                    loadCart();
                }
            });
        });


        /* ============================
        RELOAD CART
        ============================ */
        function loadCart(){
            // $("#cartArea").load(location.href + " #cartArea>*");
            $("#loading-overlay").show();

            $("#cartArea").load(location.href + " #cartArea>*", function() {
                $("#loading-overlay").hide();
            });
        }

    </script>

    <script>
        $('#select-obat').select2({
            placeholder: "Cari nama obat...",
            minimumInputLength: 2,
            ajax: {
                url: "{{ route('select.obat.search') }}",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term   // keyword pencarian
                    };
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                }
            }
        });
    </script>
@endpush


@endsection