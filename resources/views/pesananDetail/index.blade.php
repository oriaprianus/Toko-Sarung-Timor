<x-layout>


  <div class="bg-white p-6 rounded-lg shadow mx-5 mt-4 overflow-x-auto">
    <h1 class="text-2xl font-bold mb-4">Pesanan Anda</h1>

    <nav class="flex space-x-4 mb-6">
      <a href="/pesananDetail/"
        class="{{ request()->is('pesananDetail') ? 'bg-gray-900 text-white' : 'text-slate-950 hover:bg-gray-700 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">
        Semua pesanan
      </a>
      {{-- <a href="#"
        class="{{ request()->is('dikirim') ? 'bg-gray-900 text-white' : 'text-slate-950 hover:bg-gray-700 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">
        Dikirim
      </a>
      <a href="#"
        class="{{ request()->is('products') ? 'bg-gray-900 text-white' : 'text-slate-950 hover:bg-gray-700 hover:text-white' }} rounded-md px-3 py-2 text-sm font-medium">
        Diterima --}}
      </a>
    </nav>

    <div class="overflow-x-auto">
      <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-md">

        <tbody>
          @foreach ($pesananDetails as $detail)
            <tr class="hover:bg-gray-50">
              <td class="py-3 px-4 border-b border-gray-200">{{ $detail->nama }}</td>
              <td class="py-3 px-4 border-b border-gray-200"><strong>jumlah : </strong>{{ $detail->jumlah }}</td>
              <td class="py-3 px-4 border-b border-gray-200"><strong> Sub Total </strong>Rp.
                {{ number_format($detail->sub_total) }}
              </td>
              <td class="py-3 px-4 border-b border-gray-200"> <strong>Tanggal Pesan</strong>
                {{ \Carbon\Carbon::parse($detail->tanggal)->format('d-m-Y') }}</td>
              <td class="py-3 px-4 border-b border-gray-200">{{ $detail->keterangan }}</td>
              <td class="py-3 px-4 border-b border-gray-200">
                @if ($detail->gambar)
                  <img src="{{ asset($detail->gambar) }} " alt="Gambar Produk" class="w-16 h-16 object-cover rounded">
                @else
                  <span class="text-gray-400">Tidak ada gambar</span>
                @endif
              </td>
              <td class="py-3 px-4 border-b border-gray-200">
                <span
                  class="font-semibold text-sm px-3 py-1 rounded-full
                  {{ $detail->status == 'Diproses' ? 'bg-yellow-300 text-yellow-900' : '' }}
                  {{ $detail->status == 'Dikirim' ? 'bg-blue-300 text-blue-900' : '' }}
                  {{ $detail->status == 'Diterima' ? 'bg-green-300 text-green-900' : '' }}">
                  @if ($detail->status == 'Diproses')
                    Diproses
                  @elseif ($detail->status == 'Dikirim')
                    Dikirim
                  @elseif ($detail->status == 'Diterima')
                    Diterima
                  @else
                    {{ $detail->status }}
                  @endif
                </span>
              </td>
            </tr>
          @endforeach
          @if ($pesananDetails->isEmpty())
            <tr>
              <td colspan="7" class="text-center py-4 text-gray-500">tidak ada data Pesanan.</td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>
  </div>

</x-layout>
