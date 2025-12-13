@extends('adminlte::page')

@section('title', 'Tambah Data Pemasok')

@section('content_header')
    <h1 class="m-0 text-dark">Data Pemasok</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3>Tambah Data Pemasok</h3>
                </div>

                <div class="card-body">
                    <form action="{{ route('pemasok.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nama_pemasok">Nama Pemasok</label>
                            <input type="text" name="nama_pemasok" id="nama_pemasok" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="nama_kontak">Nama Kontak</label>
                            <input type="text" name="nama_kontak" id="nama_kontak" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="nomor_hp">Nomor HP</label>
                            <input type="text" name="nomor_hp" id="nomor_hp" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat">Alamat</label>
                            <input type="text" name="alamat" id="alamat" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('pemasok.index') }}" class="btn btn-danger">Batal</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
@stop
