<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $order = Order::create([
            'nama' => $request->nama,
            'wa' => $request->wa ?? $request->hp,
            'hp' => $request->hp ?? $request->wa,
            'email' => $request->email,
            'alamat' => $request->alamat,
            'items' => json_encode($request->all()),
            'produk' => $request->produk,
            'qty' => $request->qty ?? 1,
            'total' => $request->total,
            'bayar' => $request->bayar,
            'kurir' => $request->kurir,
            'catatan' => $request->catatan,
            'resi' => '-',
            'status' => 'Menunggu Konfirmasi',
            'jenis' => $request->jenis ?? 'barang',
            'platform' => $request->platform ?? 'Manual',
        ]);

        return response()->json(['success' => true, 'id' => $order->id]);
    }

    public function index()
    {
        return response()->json(Order::latest()->get());
    }

    public function konfirmasi($id)
    {
        Order::findOrFail($id)->update(['status' => 'Dikonfirmasi - Siap Dikirim']);
        return response()->json(['success' => true]);
    }

    public function tolak($id)
    {
        Order::findOrFail($id)->update(['status' => 'Ditolak']);
        return response()->json(['success' => true]);
    }
}