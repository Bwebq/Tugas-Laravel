<?php

namespace App\Http\Controllers;

use App\Models\PenulisModel;
use Illuminate\Http\Request;

class PenulisController extends Controller
{
    public function penulistampil()
    {
        $datapenulis = PenulisModel::all();

        return view('penulis/penulistampil', ['penulis' => $datapenulis]);
    }

    public function tambah()
    {
        return view('penulis/penulistambah');
    }

    public function tambahaksi(Request $request)
    {
        PenulisModel::create([
            'nama_penulis' => $request->nama_penulis,
            'hp_penulis'          => $request->hp_penulis
        ]);

        return redirect('/penulis');
    }

    public function edit($id_penulis)
    {
        $penulis = penulisModel::find($id_penulis);
        return view('penulis/penulisedit', ['penulis' => $penulis]);
    }

    public function update($id_penulis, Request $request)
    {
        $request->validate([
            'nama_penulis' => 'required',
            'hp_penulis'   => 'required'
        ]);

        $penulis = PenulisModel::findOrFail($id_penulis);
        $penulis->nama_penulis = $request->nama_penulis;
        $penulis->hp_penulis = $request->hp_penulis;
        $penulis->save();

        return redirect('/penulis');
    }

    public function destroy($id_penulis)
    {
        $penulis = PenulisModel::find($id_penulis);
        $penulis->delete();

        return redirect('/penulis');
    }
}
