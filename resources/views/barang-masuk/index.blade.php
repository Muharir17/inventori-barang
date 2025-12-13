@extends('adminlte::page')

@section('title', 'Barang Masuk')

@section('plugins.Datatables', true)

@section('content_header')
    <h1 class="m-0 text-dark">Data Barang Masuk</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <a href="{{ route('barang-masuk.create') }}" class="btn btn-md btn-primary float-right ml-2">
                        <i class="fas fa-plus"></i> Tambah Baru
                    </a>
                    <a href="{{ route('barang-masuk.print-pdf') }}" class="btn btn-md btn-danger float-right ml-2">
                        <i class="fas fa-file-pdf"></i> Cetak PDF
                    </a>
                    <a href="{{ route('barang-masuk.print-excel') }}" class="btn btn-md btn-success float-right ml-2">
                        <i class="fas fa-file-excel"></i> Cetak Excel
                    </a>
                    <a href="{{ route('barang-masuk.print-doc') }}" class="btn btn-md btn-info float-right ml-2">
                        <i class="fas fa-file-word"></i> Cetak Doc
                    </a>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Tanggal Masuk</th>
                                <th>Sumber Dana</th>
                                <th>Pemasok</th>
                                <th>Karyawan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
@stop

@push('js')
    <script>
        $(function() {
            var table = $('.table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('get.barang-masuk') }}",
                    type: 'GET'
                },
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    {data: 'tgl_masuk', name: 'tgl_masuk'},
                    {data: 'sumber_dana', name: 'sumber_dana'},
                    {data: 'pemasok.nama_pemasok', name: 'pemasok.nama_pemasok'},
                    {data: 'karyawan.user.name', name: 'karyawan.user.name'},
                    {data: 'action', name: 'action', orderable: false, searchable: false}
                ]
            });
        });
    </script>
@endpush
