@extends('dashboard.Leyout.main')

@section('container')
  <div class=" mx-auto bg-white shadow-md rounded-md p-6">
    <h2 class="text-2xl font-semibold mb-4"> Form Edit</h2>

    <form action="/dashboard/produk/{{ $produk->id }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-4">
        <label for="nama" class="block text-gray-700 text-sm font-bold mb-2">Nama Produk:</label>
        <input type="text" id="nama" name="nama" required
          class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
          value="{{ old('nama', $produk->nama) }}">
        @error('nama')
          <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-4">
        <label for="gambar" class="block text-gray-700 text-sm font-bold mb-2">Gambar:</label>
        <!-- Menampilkan gambar lama jika ada -->
        @if ($produk->gambar)
          <img src="{{ asset($produk->gambar) }}" alt="Gambar Produk" class="w-32 h-auto rounded-md shadow-md mb-2"
            value="{{ old('nama', $produk->gambar) }}">
        @else
          <img src="" alt="Gambar Produk" class="w-32 h-auto rounded-md shadow-md mb-2">
        @endif
        <input type="file" id="gambar" name="gambar"
          class="shadow appearance-none border rounded w-full px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        @error('gambar')
          <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-4">
        <label for="harga" class="block text-gray-700 text-sm font-bold mb-2">Harga:</label>
        <input type="number" id="harga" name="harga" required
          class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
          value="{{ old('harga', $produk->harga) }}">
        @error('harga')
          <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-4">
        <label for="stok" class="block text-gray-700 text-sm font-bold mb-2">Stok:</label>
        <input type="number" id="stok" name="stok" required
          class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
          value="{{ old('stok', $produk->stok) }}">
        @error('stok')
          <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="mb-4">
        <label for="keterangan" class="block text-gray-700 text-sm font-bold mb-2">Keterangan:</label>
        <textarea id="keterangan" name="keterangan" rows="3" required
          class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('keterangan', $produk->keterangan) }}</textarea>
        @error('keterangan')
          <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="flex justify-center">
        <button type="submit"
          class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded focus:outline-none focus:shadow-outline">
          Simpan
        </button>
      </div>
    </form>
  </div>
@endsection
