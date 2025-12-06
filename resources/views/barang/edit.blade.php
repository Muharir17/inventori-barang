@extends('adminlte::page')

@section('title', 'Edit Data Barang')

@section('content_header')
    <h1 class="m-0 text-dark">Data Barang</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Data Barang</h3>
                </div>

                <div class="card-body">
                    <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="nama_barang">Nama Barang</label>
                            <input type="text" name="nama_barang" id="nama_barang" class="form-control" required value="{{ $barang->nama_barang }}">
                        </div>
                        <div class="form-group">
                            <label for="merk">Merk</label>
                            <input type="text" name="merk" id="merk" class="form-control" required value="{{ $barang->merk }}">
                        </div>
                        <div class="form-group">
                            <label for="tipe">Tipe</label>
                            <input type="text" name="tipe" id="tipe" class="form-control" required value="{{ $barang->tipe }}">
                        </div>
                        <div class="form-group">
                            <label for="satuan">Satuan</label>
                            <input type="number" name="satuan" id="satuan" class="form-control" required value="{{ $barang->satuan }}">
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('barang.index') }}" class="btn btn-danger">Batal</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
@stop
