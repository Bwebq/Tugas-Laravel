<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function siswatampil()
    {
        $datasiswa = DB::table('tbl_siswa')->get();
        return view('siswa/siswatampil', ['datasiswa' => $datasiswa]);
    }

    public function tambah()
    {
        return view('siswa/tambah');
    }

    public function tambahaksi(Request $tambah)
    {
        DB::table('tbl_siswa')->insert(
            [
                'nis' => $tambah->nis,
                'nama' => $tambah->nama,
                'kelas' => $tambah->kelas,
                'alamat' => $tambah->alamat,
                'hp' => $tambah->hp
            ]
        );

        return redirect('/siswa');
    }

    public function edit($nis)
    {
        $siswa = DB::table('tbl_siswa')->where('nis', $nis)->first();
        return view('siswa/edit', ['siswa' => $siswa]);
    }

    public function update(Request $request, $nis)
    {
        DB::table('tbl_siswa')->where('nis', $nis)->update([
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'hp' => $request->hp
        ]);
        return redirect('/siswa');
    }

    public function destroy($nis)
    {
        DB::table('tbl_siswa')->where('nis', $nis)->delete();
        return redirect('/siswa');
    }

    
}
