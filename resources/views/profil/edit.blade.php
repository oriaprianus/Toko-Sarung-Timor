<x-layout>
  <div class="max-w-4xl mx-auto p-6">
    <h3 class="text-2xl font-semibold mb-6">Edit Profil Saya</h3>

    @if (session('success'))
      <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf
      @method('PUT')

      <div>
        <label for="profile_image" class="block text-gray-700 font-medium mb-1">Gambar Profil</label>
        <input type="file" id="profile_image" name="profile_image" accept="image/*"
          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
        @error('profile_image')
          <p class="text-red-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="name" class="block text-gray-700 font-medium mb-1">Nama Pengguna</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
        @error('name')
          <p class="text-red-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="email" class="block text-gray-700 font-medium mb-1">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
        @error('email')
          <p class="text-red-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="phone" class="block text-gray-700 font-medium mb-1">Nomor Telepon</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
        @error('phone')
          <p class="text-red-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="address" class="block text-gray-700 font-medium mb-1">Alamat</label>
        <textarea id="address" name="address" rows="3"
          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address', $user->address) }}</textarea>
        @error('address')
          <p class="text-red-600 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <button type="submit"
          class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Simpan</button>
      </div>
    </form>
  </div>
</x-layout>
