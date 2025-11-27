<x-layout>
  {{-- pesan jika produk yang dipesan melebihi stok --}}
  @if (session('error'))
    <div class="max-w-4xl mx-auto bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative my-4"
      role="alert">
      <strong class="font-bold">Error!</strong>
      <span class="block sm:inline">{{ session('error') }}</span>
    </div>
  @endif

  {{-- lihat produk detail products->id --}}
  <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md my-6 p-6">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Edit Produk</h2>

    <div id="cart-item" class="flex flex-col sm:flex-row items-center sm:items-start gap-6 border-b border-gray-200 pb-6">
      <!-- Product Image -->
      <div class="flex-shrink-0 w-96 rounded-lg overflow-hidden bg-gray-100 shadow">
        <img src="{{ url('') }}/{{ $pesanan->gambar }}" alt="Product Image" class="w-full h-full object-cover" />
      </div>

      <!-- Product Info -->
      <div class="flex-1 w-full text-center sm:text-left">
        <h3 class="text-2xl font-semibold text-gray-900 mb-2">{{ $pesanan->nama }}</h3>
        <table class="table-auto border-collapse w-full">
          <tbody class="py-2 ml-1">
            <tr>
              <td class="border border-gray-300">Harga</td>
              <td class="border border-gray-300">:</td>
              <td class="ml-1 border border-gray-300">
                <span id="price" class="ml-1" data-price="{{ $pesanan->harga }}">Rp.
                  {{ number_format($pesanan->harga) }}</span>
              </td>
            </tr>
            <tr>
              <td class="border border-gray-300">Stok</td>
              <td class="border border-gray-300">:</td>
              <td class="ml-1 border border-gray-300">{{ $pesanan->product_id }}</td>
            </tr>
            <tr>
              <td class="border border-gray-300">Keterangan</td>
              <td class="border border-gray-300">:</td>
              <td class="ml-1 border border-gray-300">{{ $pesanan->keterangan }}</td>
            </tr>
          </tbody>
        </table>

        <form method="post" action="{{ url('/pesanan/' . $pesanan->id) }}" onsubmit="return validateForm()">
          @csrf
          @method('PUT')
          <div class="mt-4 flex justify-between items-center">
            <div class="flex-1">
              <label for="jumlah_pesan" class="block  ">Jumlah Pesanan</label>
              <input type="number" id="jumlah_pesan" name="jumlah_pesan" min="1" max="{{ $pesanan->stok }}"
                value="{{ $pesanan->jumlah }}" class="py-0.5 ml-1 border border-gray-800 w-24" required />
            </div>

            <div class="flex-1 text-right flex flex-col items-end">
              <span>Sub Total: Rp. <span id="total-price">{{ number_format($pesanan->sub_total) }}</span></span>
              <button id="checkout"
                class="px-5 py-1.5 mt-3.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-md transition"><img
                  src="{{ asset('icons/cart.png') }}" class="w-5" alt="cart icon">
                Update
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const priceElement = document.getElementById('price');
      const jumlahPesanInput = document.getElementById('jumlah_pesan');
      const totalPriceElement = document.getElementById('total-price');

      // Ambil harga produk dari atribut data-price dan konversi ke number
      const harga = Number(priceElement.getAttribute('data-price'));

      function formatRupiah(angka) {
        return angka.toLocaleString('id-ID');
      }

      function updateSubtotal() {
        let jumlah = Number(jumlahPesanInput.value);
        if (isNaN(jumlah) || jumlah < 1) {
          jumlah = 0;
        }
        const subtotal = harga * jumlah;
        totalPriceElement.textContent = formatRupiah(subtotal);
      }

      // Update subtotal saat halaman dimuat (jika ada nilai default)
      updateSubtotal();

      // Update subtotal saat input jumlah_pesan berubah
      jumlahPesanInput.addEventListener('input', updateSubtotal);
    });
  </script>
</x-layout>
