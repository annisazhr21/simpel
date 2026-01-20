<?php

namespace App\Http\Controllers\Admin;

use App\Models\Permintaan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Auth;
use PDF;


class PermintaanController extends Controller
{
    public function index(){
        $data = Permintaan::all();
        return view('admin.permintaan.index',compact('data'));
    }

    public function tambahpermintaan(){
        return view('admin.permintaan.tambah');

    }
    
    public function insertdatapermintaan(Request $request){
        //dd($request->all());
        $data = Permintaan::create($request->all());
        if($request->hasFile('foto')){
            $request->file('foto')->move( 'fotopermintaan/',$request->file('foto')->getClientOriginalName());
            $data->foto = $request->file('foto')->getClientOriginalName();
            $data->save();
        }
        return redirect()->route('permintaan')->with('success','Data Berhasil Ditambahkan');

    }

    public function tampilkandatapermintaan($id){
        $data =permintaan::find($id);
        //dd($data);
        
        return view('admin.permintaan.edit', compact ('data'));
    }

    public function updatedatapermintaan(Request $request, $id){
        $data =permintaan::find($id);
        $data->update($request->all());
        return redirect()->route('permintaan')->with('success','Data Berhasil Di update');
        
    }

    public function deletepermintaan($id){
        $data =permintaan::find($id);
        $data->delete();
        return redirect()->route('permintaan')->with('success','Data Berhasil Di Hapus');
        
        
    }

    // public function downloadpdf() {
    //     $permintaan = Permintaan::all();
    //     $pdf = PDF::loadview('permintaan.cetak',['permintaan' => $permintaan]);
    //     return $pdf->stream('laporan_permintaan.pdf');
    // }

    // PermintaanController.php

    public function downloadpdf(Request $request) {
        $id = $request->input('id');
        $permintaan = Permintaan::find($id);

        if (!$permintaan) {
            // Data not found, set a flash message
            return redirect()->back()->with('error', 'Data not found.');
        }

        $pdf = PDF::loadview('admin.permintaan.cetak', ['permintaan' => $permintaan]);
        return $pdf->stream('laporan_permintaan.pdf');
    }

    
}

