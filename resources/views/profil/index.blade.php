<x-layout>
  <div class="max-w-4xl mx-auto p-6">
    <h3 class="text-2xl font-semibold mb-4">Profil Saya</h3>
    <p class="mb-6 text-gray-600">Kelola informasi profil Anda</p>
    <div class="flex flex-col md:flex-row items-center md:items-start space-y-6 md:space-y-0 md:space-x-8">
      <!-- Profile Image -->
      <div class="w-32 h-32 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden">
        @if (auth()->user()->profile_image)
          <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Profile Image"
            class="w-full h-full object-cover" />
        @else
          <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
            <path
              d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
          </svg>
        @endif
      </div>
      <!-- Profile Details -->
      <div class="flex-1 w-full">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
          <div>
            <label class="block text-gray-700 font-medium mb-1" for="username">Nama Pengguna</label>
            <p id="username" class="text-gray-900"> {{ auth()->user()->name ?? '-' }} </p>
          </div>
          <div>
            <label class="block text-gray-700 font-medium mb-1" for="email">Email</label>
            <p id="email" class="text-gray-900"> {{ auth()->user()->email ?? '-' }} </p>
          </div>
          <div>
            <label class="block text-gray-700 font-medium mb-1" for="phone">Nomor Telepon</label>
            <p id="phone" class="text-gray-900"> {{ auth()->user()->phone ?? '-' }} </p>
          </div>
          <div>
            <label class="block text-gray-700 font-medium mb-1" for="address">Alamat</label>
            <p id="address" class="text-gray-900"> {{ auth()->user()->address ?? '-' }} </p>
          </div>
        </div>
      </div>
    </div>
    <div class="mt-6">
      <a href="{{ route('profil.edit') }}"
        class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Edit</a>
    </div>
  </div>
</x-layout>
