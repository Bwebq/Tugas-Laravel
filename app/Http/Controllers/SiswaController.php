<?php

namespace App\Http\Controllers;

use App\Models\SiswaModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function siswatampil()
    {
        $datasiswa = SiswaModel::all();

        return view('siswa/siswatampil', ['siswa' => $datasiswa]);
    }

    public function tambah()
    {
        return view('siswa/siswatambah');
    }

    public function tambahaksi(Request $request)
    {

        SiswaModel::create([
            'nis'        => $request->nis,
            'nama_siswa' => $request->nama_siswa,
            'kelas'      => $request->kelas,
            'alamat'     => $request->alamat,
            'hp_siswa'   => $request->hp_siswa,
        ]);


        return redirect('/siswa');
    }


    public function edit($id_siswa)
    {
        $siswa = SiswaModel::find($id_siswa);
        return view('siswa/siswaedit', ['siswa' => $siswa]);
    }

    public function update($id_siswa, Request $request)
    {
        $request->validate([
            'nama_siswa' => 'required',
            'kelas'          => 'required',
            'alamat'          => 'required',
            'hp_siswa'          => 'required'
        ]);

        $siswa = SiswaModel::findOrFail($id_siswa);
        $siswa->nama_siswa = $request->nama_siswa;
        $siswa->kelas = $request->kelas;
        $siswa->alamat = $request->alamat;
        $siswa->hp_siswa = $request->hp_siswa;
        $siswa->save();
        return redirect('/siswa');
    }


    public function destroy($id_siswa)
    {
        $siswa = SiswaModel::find($id_siswa);
        $siswa->delete();

        return redirect('/siswa');
    }
}
