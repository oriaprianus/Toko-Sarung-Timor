<x-layout>
  <div class="min-h-full">
    <div class="container flex items-center justify-center min-h-screen">
      <div class=" w-full max-w-lg bg-white rounded-lg shadow-md p-8">
        <h2 class="text-2xl font-semibold text-center mb-6">Form Registrasi</h2>
        <form method="POST" action="" class="space-y-6">
          @csrf
          <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
            <input id="name" name="name" type="text" autofocus
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('name') is-invalid @enderror"
              placeholder="Nama Anda" / required value="{{ old('nama') }}">
            @error('name')
              <div class="alert text-red-600">{{ $message }}</div>
            @enderror
          </div>

          {{-- <div>
            <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
            <input id="username" name="username" type="text"
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('username') is-invalid @enderror"
              placeholder="Username" / required>
            @error('username')
              <div class="alert alert-danger">{{ $message }}</div>
            @enderror
          </div> --}}
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email Adders</label>
            <input id="email" name="email" type="email"
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('email') is-invalid @enderror"
              placeholder="nama@gmail.com"/ required value="{{ old('nama') }}">
            @error('email')
              <div class="alert text-red-600">{{ $message }}</div>
            @enderror
          </div>
          <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input id="password" name="password" type="password" required
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              placeholder="password" />
          </div>
          <div>
            <button type="submit"
              class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
              Login
            </button>
          </div>
          <div class="text-center mt-4 text-sm text-gray-600">
            sudah Punya Akun? <a href="/login" class="text-indigo-600 hover:text-indigo-800 font-medium">Login</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</x-layout>
