<?php

namespace App\Http\Controllers;

use App\Models\PetugasModel;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function petugastampil()
    {
        $datapetugas = PetugasModel::all();

        return view('petugas/petugastampil', ['petugas' => $datapetugas]);
    }

    public function tambah()
    {
        return view('petugas/petugastambah');
    }

    public function tambahaksi(Request $request)
    {
        PetugasModel::create([
            'nip'              => $request->nip,
            'nama_petugas' => $request->nama_petugas,
            'hp_petugas'       => $request->hp_petugas,
        ]);

        return redirect('/petugas');
    }

    public function edit($id_petugas)
    {
        $petugas = PetugasModel::find($id_petugas);
        return view('petugas/petugasedit', ['petugas' => $petugas]);
    }

    public function update($id_petugas, Request $request)
    {
        $request->validate([
            'nama_petugas' => 'required',
            'hp_petugas'          => 'required'
        ]);

        $petugas = PetugasModel::findOrFail($id_petugas);
        $petugas->nama_petugas = $request->nama_petugas;
        $petugas->hp_petugas = $request->hp_petugas;
        $petugas->save();

        return redirect('/petugas');
    }

    public function destroy($id_petugas)
    {
        $petugas = PetugasModel::find($id_petugas);
        $petugas->delete();

        return redirect('/petugas  ');
    }
}
