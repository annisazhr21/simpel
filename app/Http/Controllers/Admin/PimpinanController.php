<?php

namespace App\Http\Controllers\Admin;

use App\Models\Pimpinan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Auth;


class PimpinanController extends Controller
{
    public function index(){
        $data = Pimpinan::all();
        return view('admin.pimpinan.index',compact('data'));
    }

    public function tambahpimpinan(){
        return view('admin.pimpinan.tambah');

    }
    
    public function insertdatapimpinan(Request $request){
        //dd($request->all());
        Pimpinan::create($request->all());
        return redirect()->route('pimpinan')->with('success','Data Berhasil Ditambahkan');

    }

    public function tampilkandatapimpinan($id){
        $data =pimpinan::find($id);
        //dd($data);
        return view('admin.pimpinan.edit', compact ('data'));
    }

    public function updatedatapimpinan(Request $request, $id){
        $data =pimpinan::find($id);
        $data->update($request->all());
        return redirect()->route('pimpinan')->with('success','Data Berhasil Di update');
        
    }

    public function deletepimpinan($id){
        $data =pimpinan::find($id);
        $data->delete();
        return redirect()->route('pimpinan')->with('success','Data Berhasil Di Hapus');
        
        
    }

}
