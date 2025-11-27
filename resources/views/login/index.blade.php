<x-layout>
  <div class="min-h-full">
    @if (session()->has('success'))
      <div
        class="mb-4 rounded-md bg-slate-300 border border-b-slate-700 text-yellow-700 px-4 py-3 relative max-w-md mx-auto"
        role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
        <button @click="show = false"
          class="absolute top-0 bottom-0 right-0 px-4 py-3 focus:outline-none text-green-800 hover:text-yellow-900 font-bold">
          x
        </button>
      </div>
    @endif
    @if (session()->has('loginError'))
      <div
        class="mb-4 rounded-md bg-slate-300 border border-b-slate-700 text-yellow-700 px-4 py-3 relative max-w-md mx-auto"
        role="alert">
        <span class="block sm:inline">{{ session('loginError') }}</span>
        <button @click="show = false"
          class="absolute top-0 bottom-0 right-0 px-4 py-3 focus:outline-none text-green-800 hover:text-yellow-900 font-bold">
          x
        </button>
      </div>
    @endif

    <div class="container flex items-center justify-center min-h-screen">
      <div class=" w-full max-w-md bg-white rounded-lg shadow-md p-8">
        {{-- membuat alert untuk sukses login  --}}
        {{-- @if (@session('loginError'))
          <div class="border p-3 rounded-lg bg-green-600 text-center">{{ session('loginError') }}</div>
        @endif --}}


        <h2 class="text-2xl font-semibold text-center mb-6">Login</h2>
        <form method="post" action="/login" class="space-y-6">
          @csrf
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="email" autofocus required
              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm  @error('email') is-invalid @enderror"
              placeholder="nama@gmail.com" />
            @error('email')
              <div class=" text-red-600 mt-1 text-sm">{{ $message }}</div>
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
            belum registrasi? <a href="/register"
              class="text-indigo-600 hover:text-indigo-800 font-medium">Registrasi</a>
          </div>
        </form>
      </div>
    </div>


  </div>

</x-layout>
