<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  @vite('resources/css/app.css')
  <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <title>Halaman Home </title>

  </style>
</head>

<body class="h-full">
  {{-- bagian Navbar --}}
  <x-Navbar></x-Navbar>

  {{-- bagian Header diambil dari routs yang di tangkap lewat setiap halaman view dengan tulisan  <x-slot:title>{{ $title }}</x-slot:title> namun belum di jalankan  --}}
  {{-- <x-header>{{ $title }}</x-header> --}}

  {{-- bagian konten --}}
  <main class="bg-slate-200 ">
    <div class="min-h-full ">
      {{ $slot }}
    </div>
  </main>
  @include('sweetalert::alert')
</body>

</html>
