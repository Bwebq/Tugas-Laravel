<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetugasModel extends Model
{
    protected $table = 'tbl_petugas';
    protected $primaryKey = 'id_petugas';
    protected $fillable = ['nip', 'nama_petugas', 'hp_petugas'];
}
