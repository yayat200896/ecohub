<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penawaran extends Model
{
    protected $fillable = ['penawaran_id','nama_perusahaan','email','hp','estimasi','pesan','platform','status','sudah_dibaca'];
}