<?php

namespace App\Http\Controllers\Admin;

use App\Models\Opd;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Auth;


class OpdController extends Controller
{
    public function index(){
        $data = Opd::all();
        return view('admin.opd.index',compact('data'));
    }

    public function tambahopd(){
        return view('admin.opd.tambah');

    }
    
    public function insertdataopd(Request $request){
        //dd($request->all());
        Opd::create($request->all());
        return redirect()->route('opd')->with('success','Data Berhasil Ditambahkan');

    }

    public function tampilkandataopd($id){
        $data =opd::find($id);
        //dd($data);
        return view('admin.opd.edit', compact ('data'));
    }

    public function updatedataopd(Request $request, $id){
        $data =opd::find($id);
        $data->update($request->all());
        return redirect()->route('opd')->with('success','Data Berhasil Di update');
        
    }

    public function deleteopd($id){
        $data =opd::find($id);
        $data->delete();
        return redirect()->route('opd')->with('success','Data Berhasil Di Hapus');
        
        
    }

}
