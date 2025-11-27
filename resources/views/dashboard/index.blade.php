@extends('dashboard.Leyout.main')

@section('container')
  <div class="grid grid-cols-3 gap-4 mb-10">
    <div
      class=" items-center block max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
      @php
        // Menghitung jumlah pesanan aktif (status 0) untuk user yang sedang login
        $notif = \App\Models\Product::all()->count();
      @endphp
      <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 text-center  dark:text-white">Jumlah Produk
      </h5>
      <p class="font-normal text-center  text-gray-700 dark:text-gray-400">
        @if ($notif > 0)
          <span class="">
            {{ $notif }}
          </span>
        @else
          <span>Belum ada Produk</span>
        @endif
      </p>
    </div>

    <div
      class="items-center block max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
      @php
        // Menghitung jumlah pesanan aktif (status 0) untuk user yang sedang login
        $notif = \App\Models\pesananDetail::all()->count();
      @endphp
      <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 text-center  dark:text-white">Jumlah Pesanan
      </h5>
      <p class="font-normal text-center  text-gray-700 dark:text-gray-400">
        @if ($notif > 0)
          <span class="">
            {{ $notif }}
          </span>
        @else
          <span>Belum ada Pesanan</span>
        @endif
      </p>
    </div>

    <div
      class="items-center block max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
      @php
        // Menghitung jumlah pesanan aktif (status 0) untuk user yang sedang login
        $notif = \App\Models\User::all()->count();
      @endphp
      <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 text-center dark:text-white">Jumlah User</h5>
      <p class="font-normal text-center  text-gray-700 dark:text-gray-400">
        @if ($notif > 0)
          <span class="">
            {{ $notif }}
          </span>
        @else
          <span>Belum ada Users</span>
        @endif
      </p>
    </div>
  </div>

  <!-- Image Slider -->
  <div class="relative overflow-hidden">
    <div class="flex animate-slide gap-4">
      <img src="{{ url('images') }}/foto 1.jpg" alt="Image 1" class="w-100 h-48 object-cover rounded-md shadow-md">
      <img src="{{ url('images') }}/foto 2.jpg" alt="Image 1" class="w-100 h-48 object-cover rounded-md shadow-md">
      <img src="{{ url('images') }}/foto 3.jpg" alt="Image 1" class="w-100 h-48 object-cover rounded-md shadow-md">
      <img src="{{ url('images') }}/foto 4.jpg" alt="Image 1" class="w-100 h-48 object-cover rounded-md shadow-md">
      <img src="{{ url('images') }}/foto 5.jpg" alt="Image 1" class="w-100 h-48 object-cover rounded-md shadow-md">
      <img src="{{ url('images') }}/foto 6.jpg" alt="Image 1" class="w-100 h-48 object-cover rounded-md shadow-md">
      <img src="{{ url('images') }}/foto 7.jpg" alt="Image 1" class="w-100 h-48 object-cover rounded-md shadow-md">
    </div>
  </div>
  </div>

  <style>
    @keyframes slide {
      0% {
        transform: translateX(0);
      }

      100% {
        transform: translateX(-100%);
        /* Sesuaikan dengan jumlah gambar */
      }
    }

    .animate-slide {
      animation: slide 20s linear infinite;
      /* Ubah durasi sesuai keinginan */
    }
  </style>
@endsection
