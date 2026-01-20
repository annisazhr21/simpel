<?php

namespace App\Http\Controllers\Admin;

use App\Models\Programmer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Auth;


class ProgrammerController extends Controller
{
    public function index(){
        $data = Programmer::all();
        return view('admin.programmer.index',compact('data'));
    }

    public function tambahprogrammer(){
        return view('admin.programmer.tambah');

    }
    
    public function insertdataprogrammer(Request $request){
        //dd($request->all());
        Programmer::create($request->all());
        return redirect()->route('programmer')->with('success','Data Berhasil Ditambahkan');

    }

    public function tampilkandataprogrammer($id){
        $data =programmer::find($id);
        //dd($data);
        return view('admin.programmer.edit', compact ('data'));
    }

    public function updatedataprogrammer(Request $request, $id){
        $data =programmer::find($id);
        $data->update($request->all());
        return redirect()->route('programmer')->with('success','Data Berhasil Di update');
        
    }

    public function deleteprogrammer($id){
        $data =programmer::find($id);
        $data->delete();
        return redirect()->route('programmer')->with('success','Data Berhasil Di Hapus');
        
        
    }

}
