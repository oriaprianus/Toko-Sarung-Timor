<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\PesananDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use PhpParser\Node\Stmt\Foreach_;
use RealRashid\SweetAlert\Facades\Alert;

class PesananDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pesananDetails = PesananDetail::with('user')->where('user_id', Auth::id())->get();
        return view('pesananDetail.index', compact('pesananDetails'));
    }

    /**
     * Display all pesanan detail for admin dashboard.
     */
    public function dashboard()
    {
        $pesananDetails = PesananDetail::with('user')->get();
        return view('dashboard.pesanan.pesanan', compact('pesananDetails'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $id)
    {
        $pesanan = Pesanan::find($id);
        $tanggal = Carbon::now();


        // disaat checkout, user harus melengkapi data alamat dan nomor hp
        $user = User::where('id', Auth::user()->id)->first();
        if (empty($user->address)) {
            alert::error('Alamat belum dilengkapi', 'error');
            return redirect()->route('profil.index');
        }
        if (empty($user->phone)) {
            alert::error('Alamat belum dilengkapi', 'error');
            return redirect()->route('profil.index');
        }

        $pesanan_detail = new PesananDetail();
        $pesanan_detail->user_id = Auth::user()->id;
        $pesanan_detail->pesanan_id = $pesanan->id;
        $pesanan_detail->nama = $pesanan->nama;
        $pesanan_detail->jumlah = $pesanan->jumlah;
        $pesanan_detail->sub_total = $pesanan->sub_total;
        $pesanan_detail->tanggal = $tanggal;
        $pesanan_detail->keterangan = $pesanan->keterangan;
        $pesanan_detail->gambar = $pesanan->gambar;
        $pesanan_detail->status = 'Diproses';
        $pesanan_detail->save();

        // Update stok produk berdasarkan jumlah pesanan detail
        $product = Product::find($pesanan->product_id);
        if ($product) {
            $product->stok = max(0, $product->stok - $pesanan_detail->jumlah);
            $product->save();
        }

        // Hapus pesanan setelah checkout
        if ($pesanan) {
            $pesanan->delete();
        }

        Alert::toast('Barang berhasil dipesan dan stok berhasil diperbarui!', 'success')->position('center');
        return redirect('/');
    }

    /**
     * Display the specified resource.
     */
    public function show(PesananDetail $pesananDetail)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PesananDetail $pesananDetail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PesananDetail $pesananDetail) {}

    /**
     * Update status pesanan detail.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:Diproses,Dikirim,Diterima',
        ]);

        $pesananDetail = PesananDetail::findOrFail($id);
        $pesananDetail->status = $request->input('status');
        $pesananDetail->save();

        return redirect()->route('dashboard.pesanan')->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PesananDetail $pesananDetail)
    {
        // // Update stok produk saat menghapus detail pesanan
        // $product = Product::find($pesananDetail->product_id);
        // if ($product) {
        //     $product->stok += $pesananDetail->jumlah;
        //     $product->save();
        // }

        // $pesananDetail->delete();

        // Alert::toast('Detail pesanan berhasil dihapus dan stok produk diperbarui!', 'success')->position('center');
        // return redirect()->route('pesananDetail.index');
    }
}
