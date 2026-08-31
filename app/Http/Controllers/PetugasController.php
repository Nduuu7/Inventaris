<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Petugas;
use App\Models\Level;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PetugasController extends Controller
{

    public function __construct(){
        $this-> Petugas = new Petugas();
    }

    public function petugas() {
        $users = DB::table('users')->get();
        $data = [
            'users' => $this-> Petugas->allData()
        ];
    return view('petugas',['user'=>$users],$data);
    }

    public function tambahpetugas() {
    $level = Level::pluck('nama_level', 'id_level');
   $selectedID = 0;
   return view('tambahpetugas', compact('selectedID','level'));
    }
    public function simpanpetugas(Request $request){
        $users = new Petugas;

        $users->name = ucwords(strtolower($request->name));
        $users->username = ucwords(strtolower($request->username));
        $users->email = strtolower($request->email);
        $users->id_level = strtolower($request->id_level);
        $users->password = Hash::make($request->password);
        $users->email_verified_at = \Carbon\Carbon::now();
        $simpan = $users->save();

        if($simpan){
            Session::flash('success', 'Data Berhasil Ditambahkan');
            return redirect()->route('petugas');
        } else {
            Session::flash('errors', ['' => 'Data Gagal Ditambahkan']);
            return redirect()->route('petugas');
        }
    }

    public function editpetugas($id){
        $users = Petugas::where('id', $id)->first();
        $level = Level::pluck('nama_level', 'id_level');
        $selectedID = $users->id_level;
        return view('editpetugas', compact('selectedID','level') ,compact('users') );
    }

    public function updatepetugas(Request $request ){
        $users = Petugas::find($request->id);
        $users->name = ucwords(strtolower($request->name));
        $users->username = ucwords(strtolower($request->username));
        $users->email = strtolower($request->email);
        $users->id_level = strtolower($request->id_level);
        //$users->password = Hash::make($request->password);
        $users->email_verified_at = \Carbon\Carbon::now();

        if($users->update()){
            return redirect()->route('petugas')->with(['sukses' => 'Data Berhasil Diubah']);
        }else{
            return redirect()->route('petugas')->with(['error' => 'Data Gagal Diubah']);
        }
    }

    public function hapuspetugas($id){
        $users = Petugas::where('id', $id)->first();

        if($users->delete()){
            return redirect()->route('petugas')->with(['sukses' => 'Data Berhasil Dihapus']);
        }else{
            return redirect()->route('petugas')->with(['error' => 'Data Gagal DiHapus']);
        }
    }

}
