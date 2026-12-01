<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartNotif extends Model
{
    protected $fillable = ['notif_id','produk','harga','qty','gambar','platform','status'];
}