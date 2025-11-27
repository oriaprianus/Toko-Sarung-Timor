<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PesananController extends Controller
{
    public function index()
    {
        return view('pesanan.index', [
            "title" => "semua pesanan",
            "pesanan" => Pesanan::all()
        ]);
    }

    public function pesan(Request $request, $id)
    {
        $product = Product::find($id);
        $tanggal = Carbon::now();



        // validasi stok produk
        if ($request->jumlah_pesan > $product->stok) {
            return redirect('/pesanan/' . $product->id)
                ->with('error', 'Jumlah pesanan melebihi stok yang tersedia.');
        }

        // cek validasi pesanan aktif user
        // $cek_pesanan = Pesanan::where('user_id', Auth::user()->id)->where('status', 0)->first();

        // if (empty($cek_pesanan)) {

        $pesanan = new Pesanan();
        $pesanan->user_id = Auth::user()->id;
        $pesanan->product_id = $product->id;
        $pesanan->nama = $product->nama;
        $pesanan->jumlah = $request->jumlah_pesan;
        $pesanan->harga = $product->harga;
        $pesanan->sub_total = $product->harga * $request->jumlah_pesan;
        $pesanan->keterangan = $product->keterangan;
        $pesanan->gambar = $product->gambar;
        $pesanan->status = 0;
        $pesanan->save();
        // } else {
        //     // update pesanan yang sudah ada
        //     $cek_pesanan->jumlah += $request->jumlah_pesan;
        //     $cek_pesanan->sub_total = $cek_pesanan->jumlah * $cek_pesanan->harga;
        //     $cek_pesanan->save();
        // }

        Alert::toast('Barang berhasil ditambahkan!', 'success')->position('center');
        return redirect('/');
    }

    public function edit(Pesanan $pesanan)
    {
        $product = Product::find($pesanan->id);
        return view('pesanan.edit', compact('pesanan', 'product'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        // validasi data 
        $validasiData = $request->validate([
            'jumlah_pesan' => 'required|integer|min:1',
        ]);

        // update data
        $pesanan->jumlah = $validasiData['jumlah_pesan'];
        $pesanan->sub_total = $pesanan->harga * $validasiData['jumlah_pesan'];
        $pesanan->save();

        // redirect ke halaman pesanan
        Alert::toast('pesanan berhasil di perbaharui!', 'success')->position('center');
        return redirect('/pesanan');
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'status' => 'required|in:Diproses,Dikirim,Diterima',
        ]);

        $pesanan->status = $request->status;
        $pesanan->save();

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function delete(Pesanan $pesanan)
    {
        $pesanan->delete();
        Alert::toast('pesanan berhasil dihapus!', 'success')->position('center');
        return redirect('/pesanan');
    }
}
