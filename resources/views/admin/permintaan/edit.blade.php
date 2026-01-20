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
                            <h3><i class="ti-pencil"></i> Edit Data Permintaan</h3>
                            <a href="/admin/permintaan">
                                <button type="button" class="btn btn-inverse-info btn-rounded btn-sm"><i
                                        class="ti-arrow-left mr-1"></i> Back</button>
                            </a>
                        </div>
                        <hr>
                        <form action="/admin/updatedatapermintaan/{{ $data->id}}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="exampleSelect" class="form-label">Nama OPD</label>
                                <select type="text" name="namaopd" class="form-control" id="exempleSelect"
                                    aria-describedby="emailHelp">
                                    <option selescted>Pilih OPD</option>
                                    <option value="Diskominfo Padang Panjang">Diskominfo Padang Panjang</option>
                                    <option value="BPBD KESBANGPOL">BPBD KESBANGPOL</option>
                                    <option value="DINAS KESEHATAN">DINAS KESEHATAN</option>
                                    <option value="INSPEKTORAT DAERAH">INSPEKTORAT DAERAH</option>
                                    <option value="DINAS PEMUDA OLAHRAGA DAN PARIWISATA">DINAS PEMUDA OLAHRAGA DAN PARIWISATA</option>
                                    <option value="DINAS PEKERJAAN UMUM DAN PENATAAN RUANG">DINAS PEKERJAAN UMUM DAN PENATAAN RUANG</option>
                                    <option value="DINAS SOSIAL PPKBPPPA">DINAS SOSIAL PPKBPPPA</option>
                                    <option value="DINAS PANGAN DAN PERTANIAN">DINAS PANGAN DAN PERTANIAN</option>
                                    <option value="DINAS PERUMAHAN, PERMUKIMAN DAN LINGKUNGAN HIDUP">DINAS PERUMAHAN, PERMUKIMAN DAN LINGKUNGAN HIDUP</option>
                                    <option value="DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL">DINAS KEPENDUDUKAN DAN PENCATATAN SIPIL</option>
                                    <option value="DINAS PERDAGKOP DAN UKM">DINAS PERDAGKOP DAN UKM</option>
                                    <option value="DINAS PENANAMAN MODAL & PELAYANAN TERPADU SATU PINTU">DINAS PENANAMAN MODAL & PELAYANAN TERPADU SATU PINTU</option>
                                    <option value="DINAS PERPUSTAKAAN DAN KEARSIPAN">DINAS PERPUSTAKAAN DAN KEARSIPAN</option>
                                    <option value="DINAS PEMUDA OLAHRAGA DAN PARIWISATA - WISATA">DINAS PEMUDA OLAHRAGA DAN PARIWISATA - WISATA</option>
                                    <option value="DINAS PERHUBUNGAN">DINAS PERHUBUNGAN</option>
                                    <option value="BAPPEDA">BAPPEDA</option>
                                    <option value="SATPOL PP DAMKAR">SATPOL PP DAMKAR</option>
                                    <option value="KOMISI PEMILIHAN UMUM">KOMISI PEMILIHAN UMUM</option>
                                    <option value="KECAMATAN PADANG PANJANG TIMUR">KECAMATAN PADANG PANJANG TIMUR</option>
                                    <option value="KECAMATAN PADANG PANJANG BARAT">KECAMATAN PADANG PANJANG BARAT</option>
                                    <option value="RUMAH SAKIT UMUM DAERAH">RUMAH SAKIT UMUM DAERAH</option>
                                    <option value="UPTD INSTALASI FARMASI">UPTD INSTALASI FARMASI</option>
                                    <option value="UPTD RUMAH POTONG HEWAN">UPTD RUMAH POTONG HEWAN</option>
                                    <option value="UPTD KULIT">UPTD KULIT</option>
                                    <option value="UPTD PUSKESWAN">UPTD PUSKESWAN</option>
                                    <option value="UPTD PENGELOLAAN DANA BERGULIR">UPTD PENGELOLAAN DANA BERGULIR</option>
                                    <option value="UPTD PENGUJIAN KENDARAAN BERMOTOR">UPTD PENGUJIAN KENDARAAN BERMOTOR</option>
                                    <option value="UPTD BALAI BENIH IKAN">UPTD BALAI BENIH IKAN</option>
                                    <option value="UPTD METROLOGI LEGAL">UPTD METROLOGI LEGAL</option>
                                    <option value="UPTD PENGELOLAAN PASAR">UPTD PENGELOLAAN PASAR</option>
                                    <option value="UPTD PUSKESMAS KEBUN SIKOLOS">UPTD PUSKESMAS KEBUN SIKOLOS</option>
                                    <option value="UPTD PUSKESMAS BUKIT SURUNGAN">UPTD PUSKESMAS BUKIT SURUNGAN</option>
                                    <option value="UPTD PUSKESMAS GUNUNG">UPTD PUSKESMAS GUNUNG</option>
                                    <option value="UPTD PUSKESMAS KOTO KATIK">UPTD PUSKESMAS KOTO KATIK</option>
                                    <option value="BAGIAN ORGANISASI SEKRETARIAT DAERAH">BAGIAN ORGANISASI SEKRETARIAT DAERAH</option>
                                    <option value="BAGIAN PEMERINTAHAN SEKRETARIAT DAERAH">BAGIAN PEMERINTAHAN SEKRETARIAT DAERAH</option>
                                    <option value="BAGIAN HUKUM DAN HAM SEKRETARIAT DAERAH">BAGIAN HUKUM DAN HAM SEKRETARIAT DAERAH</option>
                                    <option value="BAGIAN PEREKONOMIAN SEKRETARIAT DAERAH">BAGIAN PEREKONOMIAN SEKRETARIAT DAERAH</option>
                                    <option value="BAGIAN PENGENDALIAN PEMBANGUNAN SETDAKO">BAGIAN PENGENDALIAN PEMBANGUNAN SETDAKO</option>
                                    <option value="BAGIAN KESEJAHTERAAN RAKYAT SETDAKO">BAGIAN KESEJAHTERAAN RAKYAT SETDAKO</option>
                                    <option value="BAGIAN UMUM SETDAKO">BAGIAN UMUM SETDAKO</option>
                                    <option value="BAGIAN PERENCANAAN & ANGGARAN SETDAKO">BAGIAN PERENCANAAN & ANGGARAN SETDAKO</option>
                                    <option value="BAGIAN PROTOKOL DAN DOKUMENTASI SETDAKO">BAGIAN PROTOKOL DAN DOKUMENTASI SETDAKO</option>
                                    <option value="BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA">BADAN KEPEGAWAIAN DAN PENGEMBANGAN SUMBER DAYA MANUSIA</option>
                                    <option value="BADAN PENGELOLA KEUANGAN DAERAH">BADAN PENGELOLA KEUANGAN DAERAH</option>
                                    <option value="SEKRETARIAT DPRD">SEKRETARIAT DPRD</option>
                                    <option value="SEKRETARIAT DAERAH">SEKRETARIAT DAERAH</option>
                                    <option value="PEMERINTAH KOTA PADANG PANJANG">PEMERINTAH KOTA PADANG PANJANG</option>
                                    <option value="---Lainnya---">---Lainnya---</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Instansi Lainnya</label>
                                <input type="text" name="lain" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" value="{{ $data->lain}}">
                            </div>

                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">No Telephone</label>
                                <input type="number" name="notelp" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" value="{{ $data->notelp}}">
                            </div>

                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Penanggung Jawab OPD</label>
                                <input type="text" name="pjopd" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" value="{{ $data->pjopd}}">
                            </div>
                            
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Nama Aplikasi</label>
                                <input type="text" name="namaapk" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" value="{{ $data->namaapk}}">
                            </div>

                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Deskripsi</label>
                                <input type="textarea" name="deskripsi" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" value="{{ $data->deskripsi}}">
                            </div>

                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Tanggal Dimulai</label>
                                <input type="date" name="tgldimulai" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" value="{{ $data->tgldimulai}}">
                            </div>

                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Tanggal Selesai</label>
                                <input type="date" name="tglselesai" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" value="{{ $data->tglselesai}}">
                            </div>

                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Masukkan Foto</label>
                                <input type="file" name="foto" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="emailHelp" value="{{ $data->foto}}">
                            </div>


                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- content-wrapper ends -->
    @endsection