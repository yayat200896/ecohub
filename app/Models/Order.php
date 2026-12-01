<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['nama','wa','hp','email','alamat','items','produk','qty','total','bayar','kurir','catatan','resi','status','jenis','platform','order_id'];
    protected $casts = ['items' => 'array'];
}