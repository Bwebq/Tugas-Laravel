<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerbitModel extends Model
{
    protected $table = 'tbl_penerbit';
    protected $primaryKey = 'id_penerbit';
    protected $fillable = ['nama_penerbit', 'kota', 'isbn'];
}
