<?php

namespace App\Http\Controllers;

use App\Models\Penawaran;
use Illuminate\Http\Request;

class PenawaranController extends Controller
{
    public function store(Request $request)
    {
        $penawaran = Penawaran::create([
            'nomor' => 'PNW-' . rand(100000, 999999),
            'nama_perusahaan' => $request->nama_perusahaan,
            'pic' => $request->pic,
            'wa' => $request->wa,
            'email' => $request->email,
            'produk' => $request->produk,
            'jumlah' => $request->jumlah,
            'harga_target' => $request->harga_target,
            'catatan' => $request->catatan,
            'status' => 'Menunggu',
        ]);

        return response()->json(['success' => true, 'nomor' => $penawaran->nomor]);
    }

    public function index()
    {
        return response()->json(Penawaran::latest()->get());
    }
}