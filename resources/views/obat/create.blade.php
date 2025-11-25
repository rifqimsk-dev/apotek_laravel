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
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Data Master</a></li>
                        <li class="breadcrumb-item"><a href="{{ url('obat') }}">Data Obat</a></li>
                        <li class="breadcrumb-item active">Tambah Obat</li>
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

                    <div class="card card-default">
                        <div class="card-header">
                            <h3 class="card-title">Tambah Obat Baru</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <form class="form-horizontal" action="{{ route('obat.store') }}" method="POST">
                                        @csrf
                                        <div class="form-group row">
                                            <label for="no_batch" class="col-sm-3 col-form-label">No Batch</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="no_batch" value="{{ old('no_batch') }}" class="form-control @error('no_batch') is-invalid @enderror" id="no_batch">
                                                @error('no_batch')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="nama" class="col-sm-3 col-form-label">Nama</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" id="nama">
                                                @error('nama')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="harga" class="col-sm-3 col-form-label">Harga Dasar</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="harga" value="{{ old('harga') }}" class="form-control @error('harga') is-invalid @enderror" id="harga">
                                                @error('harga')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="stok" class="col-sm-3 col-form-label">Stok Awal</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="stok" value="{{ old('stok') }}" class="form-control @error('stok') is-invalid @enderror" id="stok">
                                                @error('stok')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="merk" class="col-sm-3 col-form-label">Merk</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="merk" value="{{ old('merk') }}" class="form-control @error('merk') is-invalid @enderror" id="merk">
                                                @error('merk')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="jenis" class="col-sm-3 col-form-label">Kemasan</label>
                                            <div class="col-sm-9">
                                                <select class="form-control select2" name="jenis" style="width: 100%;">
                                                    <option>Botol</option>
                                                    <option>Pcs</option>
                                                    <option>Tablet</option>
                                                </select>
                                                @error('jenis')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="expired" class="col-sm-3 col-form-label">Expired</label>
                                            <div class="col-sm-9">
                                                <input type="date" name="expired" value="{{ old('expired') }}" class="form-control @error('expired') is-invalid @enderror" id="expired">
                                                @error('expired')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                        <!-- /.card-body -->
                                        <div class="form-group mt-5">
                                            <button type="submit" id="btnSubmit" class="btn btn-info">
                                                <span id="btnSave">
                                                    <i class="fa fa-check-circle"></i> 
                                                </span>
                                                <span id="btnSpinner" class="d-none">
                                                    <i class="fas fa-spinner fa-spin"></i>
                                                </span>
                                                <span id="btnText">Simpan</span>
                                            </button>
                                            <button type="reset" class="btn btn-default float-right">Batal</button>
                                        </div>
                                        <!-- /.card-footer -->
                                    </form>
                                </div>
                                <!-- /.col -->
                            </div>
                            <!-- /.row -->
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

@endsection