<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use RealRashid\SweetAlert\Facades\Alert;

class DashboardProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view('dashboard.produk.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('dashboard.produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'nama' => 'required|max:255',
            'gambar' => 'image|file|max:20480',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'keterangan' => 'required'
        ]);

        if ($request->file('gambar')) {
            $image = $request->file('gambar');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images'), $imageName);
            $validateData['gambar'] = 'images/' . $imageName;
        }

        Product::create($validateData);
        Alert::toast('Pesanan Berhasil ditambahkan!', 'success')->position('center');
        return redirect('/dashboard/produk');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $produk)
    {

        return view('dashboard.produk.edit', compact('produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk = Product::findOrFail($id);

        $validateData = $request->validate([
            'nama' => 'required|max:255',
            'gambar' => 'image|file|max:20480',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'keterangan' => 'required'
        ]);

        if ($request->file('gambar')) {
            $image = $request->file('gambar');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('images'), $imageName);
            $validateData['gambar'] = 'images/' . $imageName;
        } else {
            // Jika tidak upload gambar baru, gunakan gambar lama
            $validateData['gambar'] = $produk->gambar;
        }

        $produk->update($validateData);

        Alert::toast('Produk berhasil diperbarui!', 'success')->position('center');
        return redirect('/dashboard/produk');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
