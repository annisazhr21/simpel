<?php

namespace App\Http\Controllers\Admin;

use App\Models\Analys;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Auth;


class AnalysController extends Controller
{
    public function index(){
        $data = Analys::all();
        return view('admin.analys.index',compact('data'));
    }

    public function tambahanalys(){
        return view('admin.analys.tambah');

    }
    
    public function insertdataanalys(Request $request){
        //dd($request->all());
        Analys::create($request->all());
        return redirect()->route('analys')->with('success','Data Berhasil Ditambahkan');

    }

    public function tampilkandataanalys($id){
        $data =analys::find($id);
        //dd($data);
        return view('admin.analys.edit', compact ('data'));
    }

    public function updatedataanalys(Request $request, $id){
        $data =analys::find($id);
        $data->update($request->all());
        return redirect()->route('analys')->with('success','Data Berhasil Di update');
        
    }

    public function deleteanalys($id){
        $data =analys::find($id);
        $data->delete();
        return redirect()->route('analys')->with('success','Data Berhasil Di Hapus');
        
        
    }

}
