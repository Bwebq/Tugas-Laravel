<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TesArray extends Controller
{
    public function Array(){
        $nama="John Doe";
        $mobil=['Toyota','Honda','Suzuki'];
        return view('tesarray', ['var_nama'=>$nama, 'var_mobil'=>$mobil]);
    }
}
