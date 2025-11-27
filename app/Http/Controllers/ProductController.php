<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{

  public function index($id)
  {
    // $product = Product::where('id', $id)->first();
    return view('product.index', ["title" => "semua produk", "product" => Product::find($id)]);
  }

  public function create()
  {
    return view('product.create');
  }

  public function store(Request $request)
  {
    // validasi data 
    $validasiData = $request->validate([
      'nama' => 'required|max:value',
    ]);

    // simpan data
    Product::creat($validasiData);

    // redirect atau mengembalikan ke halaman home
    return redirect('product.index');
  }

  public function show()  //didalam kurung tambahkan (product,$product) 
  {
    return view('product.show', compact('product'));
  }

  public function edit()  // didalam kurung tambahkan poduct, $product
  {
    // return view('product.edit', compact('product'));
  }

  public function update(Request $request,)  // didalam kurung tambahkan peoduct, $product
  {
    // validasi data 
    $validasiData = $request->validate([
      'jumlah' => 'required|max:value',
    ]);

    // update data
    // $product->update($validasiData);

    // redirect atau mengembalikan ke halaman home
    return redirect('product.index');
  }

  public function destroy() // didalam kurung tambahkan peoduct, $product
  {
    // product  ->delete();
    return redirect('product.index');
  }









  // public function pesan(Request $request, $id)
  // {
  //   $product = Product::find($id);
  //   $tanggal = Carbon::now();


  //   // validasi stok produk
  //   if ($request->jumlah_pesan > $product->stok) {
  //     return redirect('/pesanan/' . $product->id)
  //       ->with('error', 'Jumlah pesanan melebihi stok yang tersedia.');
  //   }

  //   // cek validasi pesanan
  //   // $cek_pesanan = pesanan::where('user_id', auth::user()->id)->where('status', 0)->first();
  //   //  simpan ke database pesanan 
  //   // if (empty($cek_pesanan)) {
  //   $pesanan = new Pesanan();
  //   $pesanan->user_id = Auth::user()->id;
  //   // $pesanan->tanggal = date('Y-m-d');

  //   $pesanan->nama = $product->nama;
  //   $pesanan->jumlah = $request->jumlah_pesan;
  //   $pesanan->harga = $product->harga;
  //   $pesanan->harga = $product->harga;
  //   $pesanan->sub_total = $product->harga * $request->jumlah_pesan;
  //   $pesanan->keterangan = $product->keterangan;
  //   $pesanan->gambar = $product->gambar;
  //   $pesanan->status = 0;
  //   $pesanan->save();
  //   Alert::toast('barang berhasil ditambahkan!', 'success')->position('center');
  //   return redirect('/');
  // }
  // // simpan ke database pesanan detail 
  // $pesanan_baru = pesanan::where('user_id', auth::user()->id)->where('status', 0)->first();
  // $pesanan_detail = new PesananDetail();
  // $pesanan_detail->produk_id = $product->id;
  // $pesanan_detail->pesanan_id = $pesanan_baru->id;
  // $pesanan_detail->jumlah = $request->jumlah_pesan;
  // $pesanan_detail->sub_total = $product->harga * $request->jumlah_pesan; // harga produk * jumlah
  // $pesanan_detail->save();
  // Alert::toast('barang berhasil ditambahkan!', 'success')->position('center');
  // return redirect('/');
  // }
}
