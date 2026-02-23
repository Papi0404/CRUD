<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    //lindungi
    protected $fillable = ['nama', 'nim', 'email', 'jurusan'];
}
