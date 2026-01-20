@extends('admin.layouts.app', [
    'activePage' => 'mahasiswa',
  ])

@section('content')
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin">
              <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                  <h3 class="font-weight-bold">Data Mahasiswa</h3>
                  <h6 class="font-weight-normal mb-0">Data Fak</h6>
                </div>
                <div class="col-12 col-xl-4">
                 <div class="justify-content-end d-flex">
                  <a href="/" target="_blank">
                    <button type="button" class="btn btn-outline-primary btn-md"><i class="ti-home mr-2"></i> Visit Homepage</button>
                  </a>
                 </div>
                </div>
              </div>
            </div>
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex justify-content-between">
                    <h3><i class="ti-pencil"></i> Edit Data Fak</h3>
                    <a href="/admin/fak">
                      <button type="button" class="btn btn-inverse-info btn-rounded btn-sm"><i class="ti-arrow-left mr-1"></i> Back</button>
                    </a>
                  </div>
                  <hr>
                  <form class="forms-sample" action="/admin/fak/update/{{$fak->id}}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-group">
                      <label for="exampleInputUsername1">Nama Fak</label>
                      <input type="text" autofocus required class="form-control" name="nama" placeholder="Masukan Nama fak..." value="{{$fak->nama}}">
                    </div>
                    <div class="form-group">
                      <label for="exampleInputUsername1">Nim</label>
                      <select class="form-control" name="id_nim" required>
                        <option value="{{$nimSelect->id}}">{{$nimSelect->nama}}</option>
                        @foreach($nimAll as $data)
                          <option value="{{$data->id}}">{{$data->nama}}</option>
                        @endforeach
                      </select> 
                    </div>
                    <div class="form-group">
                      <label for="exampleInputUsername1">Nama</label>
                      <select class="form-control" name="id_nama" required>
                        <option value="{{$namaSelect->id}}">{{$namaSelect->nama}}</option>
                        @foreach($namaAll as $data)
                          <option value="{{$data->id}}">{{$data->nama}}</option>
                        @endforeach
                      </select> 
                    </div>
                    <div class="form-group">
                      <label for="exampleInputUsername1">Universitas</label>
                      <select class="form-control" name="id_universitas" required>
                        <option value="{{$universitasSelect->id}}">{{$universitasSelect->nama}}</option>
                        @foreach($universitasAll as $data)
                          <option value="{{$data->id}}">{{$data->nama}}</option>
                        @endforeach
                      </select> 
                    </div>
                    <button type="submit" class="btn btn-primary mt-1 mr-2"><i class="mdi mdi-content-save-all"></i> Update Data</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
@endsection
