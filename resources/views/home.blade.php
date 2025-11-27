<x-layout>
  {{-- ini title untuk header yang akan dikirim ke headr namun belum jadi --}}
  {{-- <x-slot:title>{{ $title }}</x-slot:title> --}}

  <h1 class=" text-center font-bold text-4xl text-slate-800">Ini Halaman Beranda</h1>
  <div class="flex justify-center mx-auto max-w-7xl px-8 py-3 sm:px-6 lg:px-8 text-inter  ">
    <img src="{{ url('images/Bg.webp') }} " class=" size-3/4 w-full h-screen" alt="foto 1">
  </div>

  <h2 class="my-5 text-center font-bold text-3xl text-slate-700">Semua Produk</h2>

  <div class="container mx-auto px-6  font-inter sm:flex sm:flex-wrap sm:gap-6 sm:justify-evenly ">
    @foreach ($products as $product)
      <div class="rounded-md shadow-lg overflow-hidden  sm:mb-0 sm:w-64 md:w-80 lg:w-72 xl:w-96  ">
        <img src=" {{ $product->gambar }}" alt="{{ $product->nama }}"
          class="w-full max-h-80 overflow-hidden hover:scale-110 transition-all duration-500">
        <div class="px-6 py-4">
          <h3 class="font-bold text-xl mb-2 text-slate-700">{{ $product->nama }}</h3>
          <p class="text-sm text-slate-600 mb-3"><strong>Rp.</strong>
            {{ number_format($product->harga) }}<strong class="ml-5">Stok :
            </strong>{{ $product->stok }} <br>
            <hr>
            <strong>Keterangan</strong> <br>
            {{ $product->keterangan }}
          </p>
          <div class="mt-4 ">
            <a href="/product/{{ $product['id'] }}"
              class=" inline-block px-4 py-2 bg-blue-700 shadow-blue-500/50 rounded-lg shadow-lg font-medium text-sm text-white border-b-gray-400 hover:bg-blue-400">Lihat
              Produk</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</x-layout>
