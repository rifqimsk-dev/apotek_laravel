@extends('layout.main')
@section('content')


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper px-3">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        Data Obat
                        <a href="{{ url('obat/create') }}" class="btn btn-sm bg-gradient-danger"><i class="fa fa-plus-circle"></i> Tambah</a> 
                        <div class="btn-group">
                            <button type="button" class="btn bg-gradient-secondary btn-sm dropdown-toggle" data-toggle="dropdown"><span class="fa fa-download"></span> Download</button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">PDF</a></li>
                                <li><a class="dropdown-item" href="{{ url('/obat/export/excel') }}">Excel</a></li>
                            </ul>
                        </div>
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Data Master</a></li>
                        <li class="breadcrumb-item active">Data Obat</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <table id="dataTableObat" class="table table-hover" style="font-size: 13px">
                                <thead bgcolor="#f0f0f0">
                                    <tr>
                                        <th>Nama</th>
                                        <th>HPP</th>
                                        <th>Harga (HPP)</th>
                                        <th>Harga Medis</th>
                                        <th>Harga Eceran</th>
                                        <th>Stok</th>
                                        <th>Expired</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
    $(function () {

        // simpan instance DataTable ke variabel
        let table = $('#dataTableObat').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url('obat/data') }}",
            columns: [
                // { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable:false, searchable:false },
                { data: 'nama', name: 'nama' },
                { data: 'harga', name: 'harga' },
                { data: 'harga_ppn', name: 'harga_ppn' },
                { data: 'harga_medis', name: 'harga_medis' },
                { data: 'harga_eceran', name: 'harga_eceran' },
                { data: 'stok', name: 'stok' },
                { data: 'expired', name: 'expired' }
            ]
        });

        // klik baris untuk masuk ke halaman detail
        $('#dataTableObat tbody').on('click', 'tr', function () {

            let data = table.row(this).data();
            if (!data) return;

            // pastikan kolom id ikut di-return dari server DataTables!
            let id = data.id_obat;

            window.location.href = "/obat/" + id;
        });

    });


    
</script>


@endsection