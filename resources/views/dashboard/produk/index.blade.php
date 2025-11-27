@extends('dashboard.Leyout.main')

@section('container')
  <div class="w-full">
    <div class="flex">
      <a href="/dashboard/produk/create"
        class="mb-3.5 border border-gray-950 hover:bg-gray-600 hover:text-white text-slate-950 text-sm font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition-colors duration-300">+
        Create New Produk</a>

    </div>

    <div class="w-full shadow-md sm:rounded-lg">
      <div class="w-full  shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left border-collapse border border-gray-900  ">
          <thead
            class="text-xs text-center text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400 border-b border-gray-200 dark:border-gray-600">
            <tr class="align-middle">
              <th class="px-6 py-3 border border-gray-900">
                Nama Produk
              </th>
              <th class="px-6 py-3 border border-gray-900">
                gambar
              </th>
              <th class="px-6 py-3 border border-gray-900">
                harga
              </th>
              <th class="px-6 py-3 border border-gray-900">
                Stok
              </th>
              <th class="px-6 py-3 border border-gray-900">
                Keterangan
              </th>
              <th class="px-6 py-3 border border-gray-900">
                Aksi
              </th>
            </tr>
          </thead>
          <tbody class="bg-white text-center">
            @foreach ($products as $produk)
              <tr class="bg-white border-b border-gray-900  ">
                <th scope="row" class="px-1.5 py-3 font-medium border border-gray-900">
                  {{ $produk->nama }}
                </th>
                <td class="px-1.5 py-0.5 border border-gray-900">
                  {{ $produk->gambar }}
                </td>
                <td class="px-1.5 py-0.5 border border-gray-900"> Rp.
                  {{ $produk->harga }}
                </td>
                <td class="px-1.5 py-0.5 border border-gray-900">
                  {{ $produk->stok }}
                </td>
                <td class="px-1.5 py-0.5 border border-gray-900">
                  {{ $produk->keterangan }}
                </td>

                <td class="px-1.5 py-0.5 border border-gray-900">
                  <div class="flex space-x-4">
                    <a href="/dashboard/produk/{{ $produk->id }}/edit"
                      class="font-medium text-blue-600 dark:text-blue-500 hover:underline">Edit</a>
                    <a href="#" class="font-medium text-red-600 dark:text-red-500 hover:underline">Hapus</a>
                  </div>
                </td>
              </tr>
            @endforeach
            <!-- More rows of data here -->
          </tbody>

        </table>
      </div>
    </div>

  </div>
@endsection
