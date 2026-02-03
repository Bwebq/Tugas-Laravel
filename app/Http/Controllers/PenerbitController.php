<?php

namespace App\Http\Controllers;

use App\Models\PenerbitModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    public function penerbittampil()
    {
        $datapenerbit = PenerbitModel::all();

        return view('penerbit/penerbittampil', ['penerbit' => $datapenerbit]);
    }

    public function tambah()
    {
        return view('penerbit/penerbittambah');
    }

    public function tambahaksi(Request $request)
    {
        PenerbitModel::create([
            'nama_penerbit' => $request->nama_penerbit,
            'kota'          => $request->kota,
            'isbn'          => $request->isbn
        ]);

        return redirect('/penerbit');
    }

    public function edit($id_penerbit)
    {
        $penerbit = PenerbitModel::find($id_penerbit);
        return view('penerbit/penerbitedit', ['penerbit' => $penerbit]);
    }

    public function update($id_penerbit, Request $request)
    {
        $request->validate([
            'nama_penerbit' => 'required',
            'kota'          => 'required',
            'isbn'          => 'required'
        ]);

        $penerbit = PenerbitModel::findOrFail($id_penerbit);
        $penerbit->nama_penerbit = $request->nama_penerbit;
        $penerbit->kota = $request->kota;
        $penerbit->isbn = $request->isbn;
        $penerbit->save();

        return redirect('/penerbit');
    }

    public function destroy($id_penerbit)
    {
        $penerbit = PenerbitModel::find($id_penerbit);
        $penerbit->delete();

        return redirect('/penerbit');
    }
}
