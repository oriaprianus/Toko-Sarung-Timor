<x-layout>
  <div class="bg-white p-6 rounded-lg shadow mx-5 mt-4 overflow-x-auto ">
    <h1 class="text-2xl font-bold mb-4">Daftar Pesanan Anda</h1>

    @if ($pesanan->isEmpty())
      <p class="text-gray-500">Belum ada produk yang ditambahkan.</p>
    @else
      <table class="min-w-full table-auto border-collapse border border-gray-300">
        <thead>
          <tr class="bg-gray-100">
            <th class="border border-gray-300 px-4 py-2 text-left">Produk</th>
            <th class="border border-gray-300 px-4 py-2 text-left">Harga</th>
            <th class="border border-gray-300 px-4 py-2 text-left">Jumlah</th>
            <th class="border border-gray-300 px-4 py-2 text-left">Sub Total</th>
            <th class="border border-gray-300 px-4 py-2 text-left">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($pesanan as $p)
            <tr class="hover:bg-gray-50">
              <td class="border border-gray-300 px-4 py-2 flex items-center space-x-4">
                <img src="{{ asset($p->gambar) }}" alt="{{ $p->nama }}" class="w-20 h-20 object-cover rounded" />
                <div>
                  <p class="font-semibold">{{ $p->nama }}</p>
                  <p class="text-gray-600 text-sm">
                    {{ $p->keterangan ?? 'Deskripsi produk tidak tersedia' }}</p>
                </div>
              </td>
              <td class="border border-gray-300 px-4 py-2">Rp
                {{ number_format($p->harga, 0, ',', '.') }}</td>
              <td class="border border-gray-300 px-4 py-2">{{ $p->jumlah }}</td>
              <td class="border border-gray-300 px-4 py-2">Rp {{ number_format($p->sub_total, 0, ',', '.') }}
              </td>
              <td class="border border-gray-300 px-4 py-2 space-x-2">
                <form action="/pesanan/{{ $p->id }}" method="GET" class="inline">
                  @csrf
                  <button type="submit"
                    class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">Edit</button>
                </form>
                <form action="/pesanan/{{ $p->id }}" method="POST" class="inline"
                  onsubmit="return confirm('Yakin ingin menghapus item ini?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">Hapus</button>
                </form>
                <form action="/pesananDetail/{{ $p->id }}" method="POST" class="inline">
                  @csrf
                  <button type="submit"
                    class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">Checkout</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif
  </div>
</x-layout>
