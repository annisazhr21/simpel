@extends('admin.layouts.app', [
'activePage' => 'master',
])

@section('content')
<!-- partial -->
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin">
                <div class="row">
                    <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                        <h3 class="font-weight-bold">Data Master</h3>
                        <h6 class="font-weight-normal mb-0">Data Permintaan</h6>
                    </div>
                    <div class="col-12 col-xl-4">
                        <div class="justify-content-end d-flex">
                            <a href="/" target="_blank">
                                <button type="button" class="btn btn-outline-primary btn-md"><i
                                        class="ti-home mr-2"></i> Visit Homepage</button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h3><i class="mdi mdi-view-list"></i> List Data Permintaan</h3>
                            <a href="/admin/tambahpermintaan">
                                <button type="button" class="btn btn-inverse-info btn-rounded btn-sm"><i
                                        class="mdi mdi-library-plus mr-1"></i> Tambah Data</button>
                            </a>
                        </div>
                        <hr>
                        @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error')}}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @endif
                        @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success')}}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        @endif
                        <div class="table-responsive">
                            <table id="example1" class="display expandable-table" style="width:100%">
                                <thead class="bg-primary" style="color: white">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama OPD</th>
                                        <th>Foto</th>
                                        <th>Instansi Lainnya</th>
                                        <th>No Telephone</th>
                                        <th>Penanggung Jawab OPD</th>
                                        <th>Nama Aplikasi</th>
                                        <th>Deskripsi</th>
                                        <th>Tanggal Dimulai</th>
                                        <th>Tanggal Selesai</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $no = 1;
                                    @endphp

                                    @foreach ($data as $row)
                                    <tr class="odd selected">
                                  
                                        <td>{{ $no++ }}</td>
                                        <td>{{$row->namaopd}}</td>
                                        <td>
                                            <img src="{{ asset('fotopermintaan/'.$row->foto) }}" alt=""style="width: 40px;;">
                                        </td>
                                        <td>{{$row->lain}}</td>
                                        <td>0{{$row->notelp}}</td>
                                        <td>{{$row->pjopd}}</td>
                                        <td>{{$row->namaapk}}</td>
                                        <td>{{$row->deskripsi}}</td>
                                        <td>{{$row->tgldimulai}}</td>
                                        <td>{{$row->tglselesai}}</td>
                                        <td>
                                            <a href="/admin/tampilkandatapermintaan/{{$row->id}}"><button class="btn btn-inverse-success btn-sm"><i class="ti-pencil"></i></button></a>
                                            <button class="btn btn-inverse-danger btn-sm" data-toggle="modal" data-target="#data-{{$row->id}}"><i class="ti-trash"></i></button>
                                            <a href="{{ route('downloadpdf', ['id' => $row->id]) }}" target="_blank" class="btn btn-info btn-md">cetak</a>
                                        </td>
                                    </tr>
                                    @endforeach ()
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- content-wrapper ends -->
    <!-- Modal -->
    @foreach($data as $row)
    <div class="modal fade" id="data-{{$row->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <h2 class="text-center">Apakah Anda Yakin Menghapus Data Ini ?<h2>
                            <hr>
                            <div class="form-group">
                                <label for="exampleInputUsername1">Nama permintaan</label>
                                <label class="form-control">{{$row->namaopd}}</label>
                            </div>
                            <div class="row mt-1">
                                <div class="col-md-6">
                                    <a href="/admin/deletepermintaan/{{$row->id}}" style="text-decoration: none;">
                                        <button type="button" class="btn btn-inverse-info btn-block">Ya</button>
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-inverse-danger btn-block" data-dismiss="modal"
                                        aria-label="Close">Tidak</button>
                                </div>
                            </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
    @endsection