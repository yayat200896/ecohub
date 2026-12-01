<?php

namespace App\Http\Controllers;

use App\Models\CartNotif;
use Illuminate\Http\Request;

class CartNotifController extends Controller
{
    public function store(Request $request)
    {
        $notif = CartNotif::create([
            'produk' => $request->produk,
            'jumlah' => $request->jumlah,
            'nama' => $request->nama,
            'wa' => $request->wa,
        ]);

        return response()->json(['success' => true, 'id' => $notif->id]);
    }

    public function index()
    {
        return response()->json(CartNotif::latest()->get());
    }
}